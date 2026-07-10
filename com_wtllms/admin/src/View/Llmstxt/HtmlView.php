<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Llmstxt;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Throwable;
use Webtolk\Component\Wtllms\Administrator\Model\LlmstxtModel;

final class HtmlView extends BaseHtmlView
{
    public ?Form $form = null;

    public ?object $item = null;

    public ?array $fileStatus = null;




    public function display($tpl = null): void
    {
        /** @var LlmstxtModel $model */
        $model = $this->getModel('Llmstxt');

        $this->form       = $model->getForm();
        $this->item       = $model->getItem(1);
        $this->fileStatus = $model->getLlmsTxtFileStatus($this->item);

        $this->addToolbar();
        $this->getDocument()->getWebAssetManager()->useScript('form.validate');

        parent::display($tpl);
    }

    private function addToolbar(): void
    {
        Factory::getApplication()->getInput()->set('hidemainmenu', true);
        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_LLMS_TXT_EDIT'), 'file-alt');

        if (Factory::getApplication()->getIdentity()->authorise('core.edit', 'com_wtllms')) {
            ToolbarHelper::apply('llmstxt.apply');
            ToolbarHelper::save('llmstxt.save');
        }

        try {
            $this->getDocument()->getToolbar()
                ->linkButton('generate')
                ->text('COM_WTLLMS_TOOLBAR_GENERATE')
                ->icon('icon-refresh')
                ->url('index.php?option=com_wtllms&task=main.generate&' . Factory::getApplication()->getFormToken() . '=1');
        } catch (Throwable) {
            ToolbarHelper::custom('main.generate', 'refresh', '', 'COM_WTLLMS_TOOLBAR_GENERATE', false);
        }

        if (!empty($this->item->id)) {
            $this->getDocument()->getToolbar()->versions('com_wtllms.llmstxt', $this->item->id);
        }
    }
}
