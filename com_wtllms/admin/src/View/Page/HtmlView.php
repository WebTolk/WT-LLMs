<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Page;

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
        $canDo = ContentHelper::getActions('com_wtllms');
        $canSave = (int) ($this->item->id ?? 0) > 0 ? $canDo->get('core.edit') : $canDo->get('core.create');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_PAGE_EDIT'), 'file-alt');

        if ($canSave) {
            ToolbarHelper::apply('page.apply');
            ToolbarHelper::save('page.save');
        }

        ToolbarHelper::cancel('page.cancel');

        $this->getDocument()->getWebAssetManager()->useScript('form.validate');

        parent::display($tpl);
    }
}
