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
use Joomla\Database\DatabaseInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Txt Builder service.
 *
 * @since  1.0.0
 */
final class TxtBuilderService
{
    /**
     * Initialise the object.
     *
     * @param   DatabaseInterface       $db                The database driver.
     * @param   ?PublicUrlService       $publicUrlService  The public url service.
     * @param   ?BuilderSupportService  $builderSupport    The builder support.
     *
     * @since   1.0.0
     */
    public function __construct(
        private readonly DatabaseInterface $db,
        private ?PublicUrlService $publicUrlService = null,
        private ?BuilderSupportService $builderSupport = null
    ) {
    }

    /**
     * Build the llms txt.
     *
     * @param   object  $llmstxt           The llmstxt.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function buildLlmsTxt(object $llmstxt): string
    {
        return $this->buildDocument((string) ($llmstxt->llms_txt ?? ''), 'llms.txt');
    }

    /**
     * Build the document.
     *
     * @param   string  $manualContent     The manually supplied Markdown.
     * @param   string  $currentFile       The current file.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function buildDocument(string $manualContent, string $currentFile): string
    {
        $this->loadGenerationLanguage();
        $profile  = $this->getBuilderSupport()->loadProfile();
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

        return implode("\n\n", array_filter($sections, static fn ($section) => trim($section) !== '')) . "\n";
    }

    /**
     * Build the profile markdown.
     *
     * @param   object  $profile           The profile record.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function buildProfileMarkdown(object $profile): string
    {
        $sections    = [];
        $profileRows = [];
        $helper      = $this->getBuilderSupport();

        $this->appendRow($profileRows, 'COM_WTLLMS_TXT_PROFILE_TYPE', trim((string) ($profile->profile_type ?? '')));
        $this->appendRow($profileRows, 'COM_WTLLMS_TXT_AUDIENCE', $this->joinList($helper->splitCsv((string) ($profile->audience ?? ''), true)));
        $this->appendRow($profileRows, 'COM_WTLLMS_TXT_SAME_AS', $this->joinList($helper->splitMixedList((string) ($profile->same_as ?? ''), true)));

        if ($profileRows !== []) {
            array_unshift($profileRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_PROFILE'));
            $sections[] = implode("\n", $profileRows);
        }

        $geoRows = [];
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_LOCATION_BOUND', (int) ($profile->is_location_bound ?? 0) === 1 ? Text::_('JYES') : '');
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_COUNTRY', trim((string) ($profile->country ?? '')));
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_REGIONS', $this->joinList($helper->splitCsv((string) ($profile->regions ?? ''), true)));
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_CITIES', $this->joinList($helper->splitCsv((string) ($profile->cities ?? ''), true)));
        $this->appendRow($geoRows, 'COM_WTLLMS_TXT_SERVICE_AREA', $this->joinList($helper->splitCsv((string) ($profile->service_area ?? ''), true)));

        if ($geoRows !== []) {
            array_unshift($geoRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_GEO'));
            $sections[] = implode("\n", $geoRows);
        }

        $contactRows = [];
        $this->appendRow($contactRows, 'COM_WTLLMS_TXT_CONTACTS_URL', $helper->buildContactsPrimaryUrl($profile));

        foreach ($helper->normalizeRows($profile->offices_json ?? '') as $row) {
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
        $this->appendListRows($rulesRows, 'COM_WTLLMS_TXT_AI_USAGE_GUIDELINES', $helper->splitLines((string) ($profile->ai_usage_guidelines ?? ''), true));
        $this->appendListRows($rulesRows, 'COM_WTLLMS_TXT_DO_NOT_CLAIM', $helper->splitLines((string) ($profile->do_not_claim ?? ''), true));
        $this->appendListRows($rulesRows, 'COM_WTLLMS_TXT_PREFERRED_SOURCES', $helper->splitLines((string) ($profile->preferred_sources ?? ''), true));
        $this->appendMultilineRule($rulesRows, 'COM_WTLLMS_TXT_FALLBACK_BEHAVIOR', (string) ($profile->fallback_behavior ?? ''));

        if ($rulesRows !== []) {
            array_unshift($rulesRows, '## ' . Text::_('COM_WTLLMS_TXT_SECTION_AI_RULES'));
            $sections[] = implode("\n", $rulesRows);
        }

        return implode("\n\n", $sections);
    }

    /**
     * Build the ai files markdown.
     *
     * @param   string  $currentFile       The current file.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function buildAiFilesMarkdown(string $currentFile): string
    {
        $files = [
            'llms.txt'  => 'COM_WTLLMS_TXT_LINK_LLMS_TXT',
            'llms.json' => 'COM_WTLLMS_TXT_LINK_LLMS_JSON',
        ];
        $rows = ['## ' . Text::_('COM_WTLLMS_TXT_SECTION_AI_FILES')];

        foreach ($files as $file => $descriptionKey) {
            $label  = $file === $currentFile ? $file . ' (' . Text::_('COM_WTLLMS_TXT_CURRENT_FILE') . ')' : $file;
            $rows[] = '- [' . $label . '](' . $this->getPublicUrlService()->buildRootFileUrl($file) . '): ' . Text::_($descriptionKey);
        }

        return implode("\n", $rows);
    }

    /**
     * Load the generation language.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function loadGenerationLanguage(): void
    {
        $languageTag = trim((string) ComponentHelper::getParams('com_wtllms')->get('generation_language', 'site'));

        if ($languageTag === '' || $languageTag === 'site') {
            $languageTag = Factory::getApplication()->getLanguage()->getTag();
        }

        Factory::getApplication()->getLanguage()->load('com_wtllms', JPATH_ADMINISTRATOR, $languageTag, true, true);
    }

    /**
     * Render the quote.
     *
     * @param   string  $value             The value to process.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function renderQuote(string $value): string
    {
        $lines = $this->getBuilderSupport()->splitLines($value, true);

        return implode("\n", array_map(static fn ($line) => '> ' . $line, $lines));
    }

    /**
     * Append the row.
     *
     * @param   array   $rows              The rows to process.
     * @param   string  $labelKey          The language label key.
     * @param   string  $value             The value to process.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function appendRow(array &$rows, string $labelKey, string $value): void
    {
        if ($value !== '') {
            $rows[] = '- ' . Text::_($labelKey) . ': ' . $value;
        }
    }

    /**
     * Append the list rows.
     *
     * @param   array   $rows              The rows to process.
     * @param   string  $labelKey          The language label key.
     * @param   array   $values            The values to process.
     *
     * @return  void
     *
     * @since   1.0.0
     */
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

    /**
     * Append the multiline rule.
     *
     * @param   array   $rows              The rows to process.
     * @param   string  $labelKey          The language label key.
     * @param   string  $value             The value to process.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function appendMultilineRule(array &$rows, string $labelKey, string $value): void
    {
        $values = $this->getBuilderSupport()->splitLines($value, true);

        if ($values === []) {
            return;
        }

        if (count($values) === 1) {
            $this->appendRow($rows, $labelKey, $values[0]);

            return;
        }

        $this->appendListRows($rows, $labelKey, $values);
    }

    /**
     * Append the office rows.
     *
     * @param   array  $rows              The rows to process.
     * @param   array  $office            The office.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function appendOfficeRows(array &$rows, array $office): void
    {
        $helper  = $this->getBuilderSupport();
        $name    = $helper->renderPlain((string) ($office['name'] ?? ''), 'com_wtllms.txt');
        $details = [];

        foreach (
            [
            'phone'         => 'COM_WTLLMS_TXT_PHONE',
            'email'         => 'COM_WTLLMS_TXT_EMAIL',
            'address'       => 'COM_WTLLMS_TXT_ADDRESS',
            'working_hours' => 'COM_WTLLMS_TXT_WORKING_HOURS',
            ] as $field => $labelKey
        ) {
            $value = $helper->renderPlain((string) ($office[$field] ?? ''), 'com_wtllms.txt');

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

    /**
     * Join List.
     *
     * @param   array  $values            The values to process.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function joinList(array $values): string
    {
        return implode(', ', $values);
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
}
