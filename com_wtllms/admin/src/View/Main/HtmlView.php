<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Main;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Webtolk\Component\Wtllms\Administrator\Model\LlmstxtModel;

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

        $this->item = $model->getItem() ?: (object) ['id' => 1, 'last_generated_at' => ''];
        $this->files = $this->prepareFileCards($model->getDashboardFiles($this->item));
        $this->canGenerate = ContentHelper::getActions('com_wtllms')->get('core.edit')
            && Factory::getApplication()->getIdentity()->authorise('wtllms.generate', 'com_wtllms');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_MAIN'), 'home');

        parent::display($tpl);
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
            'llms_txt' => 'llms.txt',
            'llms_json' => 'llms.json',
        ];

        foreach ($files as $key => $file) {
            $state = (string) ($file['state'] ?? 'missing');
            $status = $state === 'ok' ? 'ready' : $state;
            $generatedAt = trim((string) ($file['modified'] ?? ''));
            $sizeBytes = array_key_exists('size', $file) ? $file['size'] : null;

            $files[$key]['title'] = $titles[$key] ?? (string) ($file['file'] ?? '');
            $files[$key]['status'] = $status;
            $files[$key]['note_label'] = '';

            $files[$key]['generated_label'] = $generatedAt === ''
                ? Text::_('COM_WTLLMS_MAIN_FILE_GENERATED_UNKNOWN')
                : Text::sprintf('COM_WTLLMS_MAIN_FILE_GENERATED', HTMLHelper::_('date', $generatedAt, 'd.m.Y H:i'));
            $files[$key]['size_label'] = $sizeBytes === null
                ? Text::_('COM_WTLLMS_MAIN_FILE_SIZE_UNKNOWN')
                : Text::sprintf('COM_WTLLMS_MAIN_FILE_SIZE', $this->formatBytes((int) $sizeBytes));
            $files[$key]['status_label'] = match ($status) {
                'ready' => '',
                'unreadable' => Text::_('COM_WTLLMS_MAIN_FILE_UNREADABLE'),
                default => Text::_('COM_WTLLMS_MAIN_FILE_MISSING'),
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
