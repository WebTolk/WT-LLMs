<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Import;

defined('_JEXEC') or die;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

final class HtmlView extends BaseHtmlView
{
    public object $item;

    public Form $form;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->item = $model->getItem();
        $this->form = $model->getForm();

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_IMPORT_EDIT'), 'upload');

        if (ContentHelper::getActions('com_wtllms')->get('core.edit')) {
            ToolbarHelper::apply('import.apply');
            ToolbarHelper::save('import.save');
        }

        $this->getDocument()->getWebAssetManager()->useScript('form.validate');

        parent::display($tpl);
    }
}
