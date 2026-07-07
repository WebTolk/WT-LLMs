<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\Event;
use RuntimeException;

final class JsonBuilderService
{
    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly ComponentLogService $logger,
        private ?PublicUrlService $publicUrlService = null,
        private ?BuilderSupportService $builderSupport = null
    ) {
    }

    public function buildDocument(?object $document = null): array
    {
        $profile = $this->getBuilderSupport()->loadProfile();

        if ((int) ($profile->raw_json_override ?? 0) === 1 && trim((string) ($profile->raw_json ?? '')) !== '') {
            $decoded = json_decode((string) $profile->raw_json, true);

            if (!is_array($decoded) || json_last_error() !== JSON_ERROR_NONE) {
                throw new RuntimeException(Text::_('COM_WTLLMS_ERROR_RAW_JSON_OVERRIDE_INVALID'));
            }

            $decoded['ai_files'] = $this->buildAiFiles();

            return $decoded;
        }

        $json = [
            'schema_version' => '1.0',
            'generated_at' => Factory::getDate()->format(DATE_ATOM),
        ];

        $this->setIfNotEmpty($json, 'language', $this->normalizeLanguage((string) ($profile->language ?? '*')));
        $this->setIfNotEmpty($json, 'site', trim((string) ($profile->site ?? '')));
        $this->setIfNotEmpty($json, 'profile', $this->buildProfile($profile));
        $this->setIfNotEmpty($json, 'geo', $this->buildGeo($profile));
        $this->setIfNotEmpty($json, 'contacts', $this->buildContacts($profile));
        $this->setIfNotEmpty($json, 'canonical_pages', $this->loadPages());
        $this->setIfNotEmpty($json, 'intents', $this->loadIntents());
        $json['ai_files'] = $this->buildAiFiles();
        $this->applyMultilineRuleFields($json, $profile);

        $extensions = $this->decodeJsonObject((string) ($profile->extensions_json ?? ''));

        if ($extensions !== []) {
            $json['extensions'] = $extensions;
        }

        $this->triggerBeforeGenerate($json, $document, $profile);

        return $json;
    }

    public function encode(array $json): string
    {
        $encoded = json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if (!is_string($encoded)) {
            throw new RuntimeException(Text::_('COM_WTLLMS_ERROR_JSON_ENCODE_FAILED'));
        }

        return $encoded . "\n";
    }

    private function buildProfile(object $profile): array
    {
        $data = [];
        $helper = $this->getBuilderSupport();

        $this->setIfNotEmpty($data, 'name', trim((string) ($profile->profile_name ?? '')));
        $this->setIfNotEmpty($data, 'description', trim((string) ($profile->profile_description ?? '')));
        $this->setIfNotEmpty($data, 'type', trim((string) ($profile->profile_type ?? '')));
        $this->setIfNotEmpty($data, 'audience', $helper->splitCsv((string) ($profile->audience ?? '')));
        $this->setIfNotEmpty($data, 'same_as', $helper->splitMixedList((string) ($profile->same_as ?? '')));

        return $data;
    }

    private function buildGeo(object $profile): array
    {
        $data = [];
        $helper = $this->getBuilderSupport();

        if ((int) ($profile->is_location_bound ?? 0) === 1) {
            $data['is_location_bound'] = true;
        }

        $this->setIfNotEmpty($data, 'country', trim((string) ($profile->country ?? '')));
        $this->setIfNotEmpty($data, 'regions', $helper->splitCsv((string) ($profile->regions ?? '')));
        $this->setIfNotEmpty($data, 'cities', $helper->splitCsv((string) ($profile->cities ?? '')));
        $this->setIfNotEmpty($data, 'service_area', $helper->splitCsv((string) ($profile->service_area ?? '')));

        return $data;
    }

    private function buildContacts(object $profile): array
    {
        $data = [];
        $helper = $this->getBuilderSupport();

        $this->setIfNotEmpty($data, 'primary_url', $helper->buildContactsPrimaryUrl($profile));

        $offices = [];

        foreach ($helper->normalizeRows($profile->offices_json ?? '') as $row) {
            if (!is_array($row)) {
                continue;
            }

            $office = [];

            foreach (['name', 'phone', 'email', 'address', 'working_hours'] as $field) {
                $this->setIfNotEmpty($office, $field, $helper->renderPlain((string) ($row[$field] ?? ''), 'com_wtllms.contact'));
            }

            if ($office !== []) {
                $offices[] = $office;
            }
        }

        $this->setIfNotEmpty($data, 'offices', $offices);

        return $data;
    }

    private function buildAiFiles(): array
    {
        return $this->getPublicUrlService()->buildGeneratedFilesUrls();
    }

    private function loadIntents(): array
    {
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName(['intent_key', 'title', 'category', 'user_questions', 'priority', 'notes']))
            ->from($this->db->quoteName('#__wtllms_intents'))
            ->where($this->db->quoteName('state') . ' = 1')
            ->order($this->db->quoteName('ordering') . ' ASC, ' . $this->db->quoteName('title') . ' ASC');

        $rows = $this->db->setQuery($query)->loadObjectList();
        $intents = [];
        $helper = $this->getBuilderSupport();

        foreach ($rows as $row) {
            $intent = [
                'id' => (string) $row->intent_key,
                'name' => (string) $row->title,
            ];

            $this->setIfNotEmpty($intent, 'category', trim((string) $row->category));
            $this->setIfNotEmpty($intent, 'user_questions', $helper->splitLines((string) $row->user_questions));
            $this->setIfNotEmpty($intent, 'priority', trim((string) $row->priority));
            $this->setIfNotEmpty($intent, 'notes', trim((string) $row->notes));
            $intents[] = $intent;
        }

        return $intents;
    }

    private function loadPages(): array
    {
        $intentMap = $this->loadIntentKeyMap();
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName(['page_key', 'title', 'use_menu_item', 'menu_item_id', 'url', 'summary', 'page_type', 'intent_ids', 'priority', 'is_primary']))
            ->from($this->db->quoteName('#__wtllms_pages'))
            ->where($this->db->quoteName('state') . ' = 1')
            ->order($this->db->quoteName('ordering') . ' ASC, ' . $this->db->quoteName('title') . ' ASC');

        $rows = $this->db->setQuery($query)->loadObjectList();
        $pages = [];
        $helper = $this->getBuilderSupport();

        foreach ($rows as $row) {
            $page = [
                'id' => (string) $row->page_key,
                'name' => (string) $row->title,
                'url' => $this->buildPageUrl($row),
            ];

            $this->setIfNotEmpty($page, 'summary', trim((string) $row->summary));
            $this->setIfNotEmpty($page, 'type', trim((string) $row->page_type));
            $this->setIfNotEmpty($page, 'priority', trim((string) $row->priority));

            if ((int) $row->is_primary === 1) {
                $page['is_primary'] = true;
            }

            $intentIds = [];

            foreach ($helper->normalizeRows((string) $row->intent_ids) as $id) {
                $key = $intentMap[(int) $id] ?? '';

                if ($key !== '') {
                    $intentIds[] = $key;
                }
            }

            $this->setIfNotEmpty($page, 'intent_ids', $intentIds);
            $pages[] = $page;
        }

        return $pages;
    }

    private function buildPageUrl(object $row): string
    {
        $helper = $this->getBuilderSupport();

        if ((int) ($row->use_menu_item ?? 0) === 1) {
            return $helper->buildMenuItemUrl((int) ($row->menu_item_id ?? 0));
        }

        return $helper->normalizeLinkUrl((string) ($row->url ?? ''));
    }

    private function loadIntentKeyMap(): array
    {
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName(['id', 'intent_key']))
            ->from($this->db->quoteName('#__wtllms_intents'))
            ->where($this->db->quoteName('state') . ' = 1');

        $rows = $this->db->setQuery($query)->loadObjectList();
        $map = [];

        foreach ($rows as $row) {
            $map[(int) $row->id] = (string) $row->intent_key;
        }

        return $map;
    }

    private function triggerBeforeGenerate(array &$json, ?object $document, object $profile): void
    {
        PluginHelper::importPlugin('wtllms');
        $event = new Event(
            'onWtllmsBeforeGenerateJson',
            [
                'context' => 'com_wtllms.llmsjson',
                'subject' => &$json,
                'document' => $document,
                'profile' => $profile,
                'params' => ComponentHelper::getParams('com_wtllms'),
            ]
        );

        try {
            Factory::getApplication()->getDispatcher()->dispatch('onWtllmsBeforeGenerateJson', $event);
            $this->logger->info(Text::_('COM_WTLLMS_LOG_BEFORE_GENERATE_TRIGGER_PASSED'));
        } catch (\Throwable $exception) {
            $this->logger->error(Text::_('COM_WTLLMS_LOG_BEFORE_GENERATE_TRIGGER_FAILED'), ['message' => $exception->getMessage()]);

            throw $exception;
        }
    }

    private function decodeJsonObject(string $json): array
    {
        $json = trim($json);

        if ($json === '') {
            return [];
        }

        $decoded = json_decode($json, true);

        if (!is_array($decoded) || json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException(Text::_('COM_WTLLMS_ERROR_EXTENSIONS_JSON_INVALID'));
        }

        return $decoded;
    }

    private function applyMultilineRuleFields(array &$json, object $profile): void
    {
        $helper = $this->getBuilderSupport();

        foreach (['ai_usage_guidelines', 'do_not_claim', 'preferred_sources', 'fallback_behavior'] as $field) {
            $this->setIfNotEmpty($json, $field, $helper->splitLines((string) ($profile->{$field} ?? '')));
        }
    }

    private function getPublicUrlService(): PublicUrlService
    {
        return $this->publicUrlService ??= new PublicUrlService();
    }

    private function getBuilderSupport(): BuilderSupportService
    {
        return $this->builderSupport ??= new BuilderSupportService($this->db, $this->getPublicUrlService());
    }

    private function normalizeLanguage(string $language): string
    {
        $language = trim($language);

        return $language === '*' ? '' : $language;
    }

    private function setIfNotEmpty(array &$target, string $key, mixed $value): void
    {
        if ($value === '' || $value === [] || $value === null) {
            return;
        }

        $target[$key] = $value;
    }
}
