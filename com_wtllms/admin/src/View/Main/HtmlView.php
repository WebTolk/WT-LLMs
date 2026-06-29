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
use Webtolk\Component\Wtllms\Administrator\Model\DocumentModel;

final class HtmlView extends BaseHtmlView
{
    public object $item;

    public array $files = [];

    public bool $canGenerate = false;

    public function display($tpl = null): void
    {
        /** @var DocumentModel $model */
        $model = $this->getModel('Document');

        $this->item = $model->getItem() ?: (object) ['id' => 1, 'last_generated_at' => ''];
        $this->files = $this->prepareFileCards($model->getDashboardFiles($this->item));
        $this->canGenerate = ContentHelper::getActions('com_wtllms')->get('core.edit')
            && Factory::getApplication()->getIdentity()->authorise('wtllms.generate', 'com_wtllms');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_MAIN'), 'home');

        parent::display($tpl);
    }

    private function prepareFileCards(array $files): array
    {
        $titles = [
            'llms_txt' => 'llms.txt',
            'llms_full_txt' => 'llms-full.txt',
            'llms_json' => 'llms.json',
        ];

        foreach ($files as $key => $file) {
            $status = (string) ($file['status'] ?? 'missing');
            $generatedAt = trim((string) ($file['generated_at'] ?? ''));
            $sizeBytes = $file['size_bytes'] ?? null;

            $files[$key]['title'] = $titles[$key] ?? (string) ($file['filename'] ?? '');
            $files[$key]['note_label'] = '';

            if ($status === 'planned') {
                $files[$key]['generated_label'] = '';
                $files[$key]['size_label'] = '';
                $files[$key]['status_label'] = '';
                $files[$key]['note_label'] = Text::_('COM_WTLLMS_MAIN_LLMS_FULL_FUTURE');
                $files[$key]['is_ready'] = false;

                continue;
            }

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
