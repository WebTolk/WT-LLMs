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
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

final class TxtBuilderService
{
    public function __construct(
        private readonly DatabaseInterface $db,
        private ?PublicUrlService $publicUrlService = null
    )
    {
    }

    public function buildLlmsTxt(object $document): string
    {
        return $this->buildDocument((string) ($document->llms_txt ?? ''), 'llms.txt');
    }

    public function buildLlmsFullTxt(object $document): string
    {
        $this->loadGenerationLanguage();

        return implode("\n\n", [
            '# llms-full.txt',
            Text::_('COM_WTLLMS_LLMS_FULL_STUB_FILE_BODY'),
            $this->buildAiFilesMarkdown('llms-full.txt'),
        ]) . "\n";
    }

    private function buildDocument(string $manualContent, string $currentFile): string
    {
        $this->loadGenerationLanguage();
        $profile = $this->loadProfile();
        $sections = [];

        $title = trim((string) ($profile->profile_name ?? ''));

        if ($title === '') {
            $title = (string) Factory::getApplication()->get('sitename');
        }

        $description = trim((string) ($profile->profile_description ?? ''));

        if ($description === '') {
            $description = (string) Factory::getApplication()->get('MetaDesc');
        }

        $sections[] = '# ' . $title;

        if ($description !== '') {
            $sections[] = $this->renderQuote($description);
        }

        $profileMarkdown = $this->buildProfileMarkdown($profile);

        if ($profileMarkdown !== '') {
            $sections[] = $profileMarkdown;
        }

        $manualContent = trim($manualContent);

        if ($manualContent !== '') {
            $sections[] = $manualContent;
        }

        $sections[] = $this->buildAiFilesMarkdown($currentFile);

        return implode("\n\n", array_filter($sections, static fn($section) => trim($section) !== '')) . "\n";
    }

    private function buildProfileMarkdown(object $profile): string
    {
        $sections = [];
        $profileRows = [];

        $this->appendRow($profileRows, 'COM_WTLLMS_TXT_PROFILE_TYPE', trim((string) ($profile->profile_type ?? '')));
        $this->appendRow($profileRows, 'COM_WTLLMS_TXT_AUDIENCE', $this->joinList($this->splitCsv((string) ($profile->audience ?? ''))));
        $this->appendRow($profileRows, 'COM_WTLLMS_TXT_SAME_AS', $this->joinList($this->splitMixedList((string) ($profile->same_as ?? ''))));

        if ($profileRows !== []) {
            array_unshift($profileRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_PROFILE'));
            $sections[] = implode("\n", $profileRows);
        }

        $geoRows = [];
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_LOCATION_BOUND', (int) ($profile->is_location_bound ?? 0) === 1 ? Text::_('JYES') : '');
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_COUNTRY', trim((string) ($profile->country ?? '')));
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_REGIONS', $this->joinList($this->splitCsv((string) ($profile->regions ?? ''))));
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_CITIES', $this->joinList($this->splitCsv((string) ($profile->cities ?? ''))));
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_SERVICE_AREA', $this->joinList($this->splitCsv((string) ($profile->service_area ?? ''))));

        if ($geoRows !== []) {
            array_unshift($geoRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_GEO'));
            $sections[] = implode("\n", $geoRows);
        }

        $contactRows = [];
        $this->appendRow($contactRows, 'COM_WTLLMS_TXT_CONTACTS_URL', $this->buildContactsPrimaryUrl($profile));

        foreach ($this->normalizeRows($profile->offices_json ?? '') as $row) {
            if (!is_array($row)) {
                continue;
            }

            $this->appendOfficeRows($contactRows, $row);
        }

        if ($contactRows !== []) {
            array_unshift($contactRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_CONTACTS'));
            $sections[] = implode("\n", $contactRows);
        }

        $rulesRows = [];
        $this->appendListRows($rulesRows, 'COM_WTLLMS_TXT_AI_USAGE_GUIDELINES', $this->splitLines((string) ($profile->ai_usage_guidelines ?? '')));
        $this->appendListRows($rulesRows, 'COM_WTLLMS_TXT_DO_NOT_CLAIM', $this->splitLines((string) ($profile->do_not_claim ?? '')));
        $this->appendListRows($rulesRows, 'COM_WTLLMS_TXT_PREFERRED_SOURCES', $this->splitLines((string) ($profile->preferred_sources ?? '')));
        $this->appendMultilineRule($rulesRows, 'COM_WTLLMS_TXT_FALLBACK_BEHAVIOR', (string) ($profile->fallback_behavior ?? ''));

        if ($rulesRows !== []) {
            array_unshift($rulesRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_AI_RULES'));
            $sections[] = implode("\n", $rulesRows);
        }

        return implode("\n\n", $sections);
    }

    private function buildAiFilesMarkdown(string $currentFile): string
    {
        $files = [
            'llms.txt' => 'COM_WTLLMS_TXT_LINK_LLMS_TXT',
            'llms-full.txt' => 'COM_WTLLMS_TXT_LINK_LLMS_FULL',
            'llms.json' => 'COM_WTLLMS_TXT_LINK_LLMS_JSON',
        ];
        $rows = ['## ' . Text::_('COM_WTLLMS_TXT_SECTION_AI_FILES')];

        foreach ($files as $file => $descriptionKey) {
            $label = $file === $currentFile ? $file . ' (' . Text::_('COM_WTLLMS_TXT_CURRENT_FILE') . ')' : $file;
            $rows[] = '- [' . $label . '](' . $this->getPublicUrlService()->buildRootFileUrl($file) . '): ' . Text::_($descriptionKey);
        }

        return implode("\n", $rows);
    }

    private function loadProfile(): object
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wtllms_profiles'))
            ->where($this->db->quoteName('id') . ' = 1');

        return $this->db->setQuery($query)->loadObject() ?: (object) ['id' => 1];
    }

    private function loadGenerationLanguage(): void
    {
        $languageTag = trim((string) ComponentHelper::getParams('com_wtllms')->get('generation_language', 'site'));

        if ($languageTag === '' || $languageTag === 'site') {
            $languageTag = Factory::getApplication()->getLanguage()->getTag();
        }

        Factory::getApplication()->getLanguage()->load('com_wtllms', JPATH_ADMINISTRATOR, $languageTag, true, true);
    }

    private function buildContactsPrimaryUrl(object $profile): string
    {
        if ((int) ($profile->contacts_use_menu_item ?? 0) === 1) {
            return $this->buildMenuItemUrl((int) ($profile->contacts_menu_item ?? 0));
        }

        return $this->normalizeLinkUrl((string) ($profile->contacts_primary_url ?? ''));
    }

    private function buildMenuItemUrl(int $itemId): string
    {
        return $this->getPublicUrlService()->buildMenuItemUrl($itemId);
    }

    private function normalizeLinkUrl(string $url): string
    {
        return $this->getPublicUrlService()->normalizeSiteUrl($url);
    }

    private function renderQuote(string $value): string
    {
        $lines = $this->splitLines($value);

        return implode("\n", array_map(static fn($line) => '> ' . $line, $lines));
    }

    private function renderPlain(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        PluginHelper::importPlugin('content');
        $item = (object) ['text' => $value];
        Factory::getApplication()->getDispatcher()->dispatch(
            'onContentPrepare',
            new ContentPrepareEvent('onContentPrepare', ['context' => 'com_wtllms.txt', 'subject' => $item, 'params' => new Registry()])
        );

        return trim(preg_replace('/\s+/u', ' ', strip_tags((string) $item->text)) ?? '');
    }

    private function appendRow(array &$rows, string $labelKey, string $value): void
    {
        if ($value !== '') {
            $rows[] = '- ' . Text::_($labelKey) . ': ' . $value;
        }
    }

    private function appendListRows(array &$rows, string $labelKey, array $values): void
    {
        if ($values === []) {
            return;
        }

        $rows[] = '- ' . Text::_($labelKey) . ':';

        foreach ($values as $value) {
            $rows[] = '  - ' . $value;
        }
    }

    private function appendMultilineRule(array &$rows, string $labelKey, string $value): void
    {
        $values = $this->splitLines($value);

        if ($values === []) {
            return;
        }

        if (count($values) === 1) {
            $this->appendRow($rows, $labelKey, $values[0]);

            return;
        }

        $this->appendListRows($rows, $labelKey, $values);
    }

    private function appendOfficeRows(array &$rows, array $office): void
    {
        $name = $this->renderPlain((string) ($office['name'] ?? ''));
        $details = [];

        foreach ([
            'phone' => 'COM_WTLLMS_TXT_PHONE',
            'email' => 'COM_WTLLMS_TXT_EMAIL',
            'address' => 'COM_WTLLMS_TXT_ADDRESS',
            'working_hours' => 'COM_WTLLMS_TXT_WORKING_HOURS',
        ] as $field => $labelKey) {
            $value = $this->renderPlain((string) ($office[$field] ?? ''));

            if ($value !== '') {
                $details[] = '  - ' . Text::_($labelKey) . ': ' . $value;
            }
        }

        if ($name === '' && $details === []) {
            return;
        }

        $rows[] = $name !== ''
            ? '- ' . Text::_('COM_WTLLMS_TXT_OFFICE') . ': ' . $name
            : '- ' . Text::_('COM_WTLLMS_TXT_OFFICE');

        array_push($rows, ...$details);
    }

    private function joinList(array $values): string
    {
        return implode(', ', $values);
    }

    private function splitCsv(string $value): array
    {
        $jsonList = $this->decodeStringList($value);

        if ($jsonList !== null) {
            return $jsonList;
        }

        return array_values(array_filter(array_map('trim', explode(',', $value)), static fn($item) => $item !== ''));
    }

    private function splitLines(string $value): array
    {
        $jsonList = $this->decodeStringList($value);

        if ($jsonList !== null) {
            return $jsonList;
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $value) ?: []), static fn($item) => $item !== ''));
    }

    private function splitMixedList(string $value): array
    {
        $jsonList = $this->decodeStringList($value);

        if ($jsonList !== null) {
            return $jsonList;
        }

        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/u', $value) ?: []), static fn($item) => $item !== ''));
    }

    private function decodeStringList(string $value): ?array
    {
        $value = trim($value);

        if ($value === '' || !str_starts_with($value, '[')) {
            return null;
        }

        $decoded = json_decode($value, true);

        if (!is_array($decoded) || json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return array_values(array_filter(array_map(static fn($item) => trim((string) $item), $decoded), static fn($item) => $item !== ''));
    }

    private function normalizeRows(mixed $rows): array
    {
        if ($rows instanceof Registry) {
            return $rows->toArray();
        }

        if (is_string($rows)) {
            $decoded = json_decode($rows, true);

            return is_array($decoded) ? array_values($decoded) : [];
        }

        return is_array($rows) ? array_values($rows) : [];
    }

    private function getPublicUrlService(): PublicUrlService
    {
        return $this->publicUrlService ??= new PublicUrlService();
    }
}
