<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\Event;
use RuntimeException;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Json Builder service.
 *
 * @since  1.0.0
 */
final class JsonBuilderService
{
    /**
     * Initialise the object.
     *
     * @param   DatabaseInterface       $db                The database driver.
     * @param   ComponentLogService     $logger            The logger.
     * @param   ?PublicUrlService       $publicUrlService  The public url service.
     * @param   ?BuilderSupportService  $builderSupport    The builder support.
     *
     * @since   1.0.0
     */
    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly ComponentLogService $logger,
        private ?PublicUrlService $publicUrlService = null,
        private ?BuilderSupportService $builderSupport = null
    ) {
    }

    /**
     * Build the document.
     *
     * @param   ?object  $llmstxt           The llmstxt.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function buildDocument(?object $llmstxt = null): array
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
            'generated_at'   => Factory::getDate()->format(DATE_ATOM),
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

        $this->triggerBeforeGenerate($json, $llmstxt, $profile);

        return $json;
    }

    /**
     * Encode.
     *
     * @param   array  $json              The JSON value.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function encode(array $json): string
    {
        $encoded = json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if (!is_string($encoded)) {
            throw new RuntimeException(Text::_('COM_WTLLMS_ERROR_JSON_ENCODE_FAILED'));
        }

        return $encoded . "\n";
    }

    /**
     * Build the profile.
     *
     * @param   object  $profile           The profile record.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function buildProfile(object $profile): array
    {
        $data   = [];
        $helper = $this->getBuilderSupport();

        $this->setIfNotEmpty($data, 'name', trim((string) ($profile->profile_name ?? '')));
        $this->setIfNotEmpty($data, 'description', trim((string) ($profile->profile_description ?? '')));
        $this->setIfNotEmpty($data, 'type', trim((string) ($profile->profile_type ?? '')));
        $this->setIfNotEmpty($data, 'audience', $helper->splitCsv((string) ($profile->audience ?? '')));
        $this->setIfNotEmpty($data, 'same_as', $helper->splitMixedList((string) ($profile->same_as ?? '')));

        return $data;
    }

    /**
     * Build the geo.
     *
     * @param   object  $profile           The profile record.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function buildGeo(object $profile): array
    {
        $data   = [];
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

    /**
     * Build the contacts.
     *
     * @param   object  $profile           The profile record.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function buildContacts(object $profile): array
    {
        $data   = [];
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

    /**
     * Build the ai files.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function buildAiFiles(): array
    {
        return $this->getPublicUrlService()->buildGeneratedFilesUrls();
    }

    /**
     * Load the intents.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function loadIntents(): array
    {
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName(['intent_key', 'title', 'category', 'user_questions', 'priority', 'notes']))
            ->from($this->db->quoteName('#__wtllms_intents'))
            ->where($this->db->quoteName('state') . ' = 1')
            ->order($this->db->quoteName('ordering') . ' ASC, ' . $this->db->quoteName('title') . ' ASC');

        $rows    = $this->db->setQuery($query)->loadObjectList();
        $intents = [];
        $helper  = $this->getBuilderSupport();

        foreach ($rows as $row) {
            $intent = [
                'id'   => (string) $row->intent_key,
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

    /**
     * Load the pages.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function loadPages(): array
    {
        $intentMap = $this->loadIntentKeyMap();
        $query     = $this->db->getQuery(true)
            ->select($this->db->quoteName(['page_key', 'title', 'use_menu_item', 'menu_item_id', 'url', 'summary', 'page_type', 'intent_ids', 'priority', 'is_primary']))
            ->from($this->db->quoteName('#__wtllms_pages'))
            ->where($this->db->quoteName('state') . ' = 1')
            ->order($this->db->quoteName('ordering') . ' ASC, ' . $this->db->quoteName('title') . ' ASC');

        $rows   = $this->db->setQuery($query)->loadObjectList();
        $pages  = [];
        $helper = $this->getBuilderSupport();

        foreach ($rows as $row) {
            $page = [
                'id'   => (string) $row->page_key,
                'name' => (string) $row->title,
                'url'  => $this->buildPageUrl($row),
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

    /**
     * Build the page url.
     *
     * @param   object  $row               The row.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function buildPageUrl(object $row): string
    {
        $helper = $this->getBuilderSupport();

        if ((int) ($row->use_menu_item ?? 0) === 1) {
            return $helper->buildMenuItemUrl((int) ($row->menu_item_id ?? 0));
        }

        return $helper->normalizeLinkUrl((string) ($row->url ?? ''));
    }

    /**
     * Load the intent key map.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function loadIntentKeyMap(): array
    {
        $query = $this->db->getQuery(true)
            ->select($this->db->quoteName(['id', 'intent_key']))
            ->from($this->db->quoteName('#__wtllms_intents'))
            ->where($this->db->quoteName('state') . ' = 1');

        $rows = $this->db->setQuery($query)->loadObjectList();
        $map  = [];

        foreach ($rows as $row) {
            $map[(int) $row->id] = (string) $row->intent_key;
        }

        return $map;
    }

    /**
     * Trigger Before Generate.
     *
     * @param   array    $json              The JSON value.
     * @param   ?object  $llmstxt           The llmstxt.
     * @param   object   $profile           The profile record.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function triggerBeforeGenerate(array &$json, ?object $llmstxt, object $profile): void
    {
        PluginHelper::importPlugin('wtllms');
        $event = new Event(
            'onWtllmsBeforeGenerateJson',
            [
                'context' => 'com_wtllms.llmsjson',
                'subject' => &$json,
                'llmstxt' => $llmstxt,
                'profile' => $profile,
                'params'  => ComponentHelper::getParams('com_wtllms'),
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

    /**
     * Decode the json object.
     *
     * @param   string  $json              The JSON value.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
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

    /**
     * Apply Multiline Rule Fields.
     *
     * @param   array   $json              The JSON value.
     * @param   object  $profile           The profile record.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function applyMultilineRuleFields(array &$json, object $profile): void
    {
        $helper = $this->getBuilderSupport();

        foreach (['ai_usage_guidelines', 'do_not_claim', 'preferred_sources', 'fallback_behavior'] as $field) {
            $this->setIfNotEmpty($json, $field, $helper->splitLines((string) ($profile->{$field} ?? '')));
        }
    }

    /**
     * Get the public url service.
     *
     * @return  PublicUrlService  The resulting value.
     *
     * @since   1.0.0
     */
    private function getPublicUrlService(): PublicUrlService
    {
        return $this->publicUrlService ??= new PublicUrlService();
    }

    /**
     * Get the builder support.
     *
     * @return  BuilderSupportService  The resulting value.
     *
     * @since   1.0.0
     */
    private function getBuilderSupport(): BuilderSupportService
    {
        return $this->builderSupport ??= new BuilderSupportService($this->db, $this->getPublicUrlService());
    }

    /**
     * Normalize the language.
     *
     * @param   string  $language          The language tag.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function normalizeLanguage(string $language): string
    {
        $language = trim($language);

        return $language === '*' ? '' : $language;
    }

    /**
     * Set the if not empty.
     *
     * @param   array   $target            The target data.
     * @param   string  $key               The key.
     * @param   mixed   $value             The value to process.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function setIfNotEmpty(array &$target, string $key, mixed $value): void
    {
        if ($value === '' || $value === [] || $value === null) {
            return;
        }

        $target[$key] = $value;
    }
}
