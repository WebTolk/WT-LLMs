<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Main;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;
use Webtolk\Component\Wtllms\Administrator\Model\LlmstxtModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Html View implementation.
 *
 * @since  1.0.0
 */
final class HtmlView extends BaseHtmlView
{
    /**
     * The current item.
     *
     * @var    object
     * @since  1.0.0
     */
    public object $item;

    /**
     * The generated file cards.
     *
     * @var    array
     * @since  1.0.0
     */
    public array $files = [];

    /**
     * Whether the current user can generate files.
     *
     * @var    bool
     * @since  1.0.0
     */
    public bool $canGenerate = false;

    /**
     * The localized AI-agent setup prompt.
     *
     * @var    string
     * @since  1.0.0
     */
    public string $agentPrompt = '';

    /**
     * Display the view.
     *
     * @param   mixed  $tpl               The template file to load.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function display($tpl = null): void
    {
        /** @var LlmstxtModel $model */
        $model = $this->getModel('Llmstxt');

        $this->item        = $model->getItem() ?: (object) ['id' => 1, 'last_generated_at' => ''];
        $this->files       = $this->prepareFileCards($model->getDashboardFiles($this->item));
        $this->agentPrompt = $this->prepareAgentPrompt();
        $this->canGenerate = ContentHelper::getActions('com_wtllms')->get('core.edit')
            && Factory::getApplication()->getIdentity()->authorise('wtllms.generate', 'com_wtllms');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_MAIN'), 'home');

        if (Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wtllms')) {
            ToolbarHelper::preferences('com_wtllms');
        }

        if ($this->agentPrompt !== '') {
            $this->getDocument()->getWebAssetManager()->registerAndUseScript(
                'com_wtllms.admin-dashboard-prompt.runtime',
                'media/com_wtllms/js/admin-dashboard-prompt.js',
                ['version' => 'auto'],
                ['defer'   => true]
            );
        }

        parent::display($tpl);
    }

    /**
     * Prepare the localized AI-agent setup prompt.
     *
     * @return  string  The resulting prompt.
     *
     * @since   1.0.0
     */
    private function prepareAgentPrompt(): string
    {
        $path = $this->getAgentPromptPath();

        if ($path === '' || !is_readable($path)) {
            return '';
        }

        $prompt = file_get_contents($path);

        if ($prompt === false) {
            return '';
        }

        return strtr($prompt, $this->getAgentPromptShortcodes());
    }

    /**
     * Get the localized AI-agent setup prompt path.
     *
     * @return  string  The readable prompt path.
     *
     * @since   1.0.0
     */
    private function getAgentPromptPath(): string
    {
        $languageTag = Factory::getApplication()->getLanguage()->getTag();
        $candidates  = [];

        if (str_starts_with(strtolower($languageTag), 'ru')) {
            $candidates[] = 'ru-RU';
        }

        $candidates[] = $languageTag;
        $candidates[] = 'en-GB';
        $candidates[] = 'ru-RU';

        foreach (array_unique($candidates) as $candidate) {
            $path = JPATH_ROOT . '/media/com_wtllms/prompts/get-started-prompt-for-ai.' . $candidate . '.txt';

            if (is_readable($path)) {
                return $path;
            }
        }

        return '';
    }

    /**
     * Get site-derived prompt shortcode replacements.
     *
     * @return  array  The shortcode replacement map.
     *
     * @since   1.0.0
     */
    private function getAgentPromptShortcodes(): array
    {
        $siteUrl = rtrim(Uri::root(), '/') . '/';

        return [
            '{{SITE_URL}}'      => $siteUrl,
            '{{SCHEMA_URL}}'    => $siteUrl . 'api/index.php/v1/wtllms/llmsjson/schema',
            '{{LLMS_TXT_URL}}'  => $siteUrl . 'llms.txt',
            '{{LLMS_JSON_URL}}' => $siteUrl . 'llms.json',
        ];
    }

    /**
     * Prepare the file cards.
     *
     * @param   array  $files             The files.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function prepareFileCards(array $files): array
    {
        $titles = [
            'llms_txt'  => 'llms.txt',
            'llms_json' => 'llms.json',
        ];

        foreach ($files as $key => $file) {
            $state       = (string) ($file['state'] ?? 'missing');
            $status      = $state === 'ok' ? 'ready' : $state;
            $generatedAt = trim((string) ($file['modified'] ?? ''));
            $sizeBytes   = array_key_exists('size', $file) ? $file['size'] : null;

            $files[$key]['title']      = $titles[$key] ?? (string) ($file['file'] ?? '');
            $files[$key]['status']     = $status;
            $files[$key]['note_label'] = '';

            $files[$key]['generated_label'] = $generatedAt === ''
                ? Text::_('COM_WTLLMS_MAIN_FILE_GENERATED_UNKNOWN')
                : Text::sprintf('COM_WTLLMS_MAIN_FILE_GENERATED', HTMLHelper::_('date', $generatedAt, 'd.m.Y H:i'));
            $files[$key]['size_label'] = $sizeBytes === null
                ? Text::_('COM_WTLLMS_MAIN_FILE_SIZE_UNKNOWN')
                : Text::sprintf('COM_WTLLMS_MAIN_FILE_SIZE', $this->formatBytes((int) $sizeBytes));
            $files[$key]['status_label'] = match ($status) {
                'ready'      => '',
                'unreadable' => Text::_('COM_WTLLMS_MAIN_FILE_UNREADABLE'),
                default      => Text::_('COM_WTLLMS_MAIN_FILE_MISSING'),
            };
            $files[$key]['is_ready'] = $status === 'ready';
        }

        return $files;
    }

    /**
     * Format Bytes.
     *
     * @param   integer  $bytes             The bytes.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' B';
        }

        $units = ['KB', 'MB', 'GB'];
        $value = $bytes / 1024;

        foreach ($units as $unit) {
            if ($value < 1024 || $unit === 'GB') {
                return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.') . ' ' . $unit;
            }

            $value /= 1024;
        }

        return $bytes . ' B';
    }
}
