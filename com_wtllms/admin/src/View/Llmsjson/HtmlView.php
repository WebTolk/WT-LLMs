<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Llmsjson;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Throwable;

final class HtmlView extends BaseHtmlView
{
    public function display($tpl = null): void
    {
        $this->addToolbar();

        parent::display($tpl);
    }

    private function addToolbar(): void
    {
        Factory::getApplication()->getInput()->set('hidemainmenu', true);
        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_LLMS_JSON_EDIT'), 'code');

        try {
            $this->getDocument()->getToolbar()
                ->linkButton('generate')
                ->text('COM_WTLLMS_TOOLBAR_GENERATE')
                ->icon('icon-refresh')
                ->url('index.php?option=com_wtllms&task=main.generate&' . Factory::getApplication()->getFormToken() . '=1');
        } catch (Throwable) {
            ToolbarHelper::custom('main.generate', 'refresh', '', 'COM_WTLLMS_TOOLBAR_GENERATE', false);
        }
    }
}