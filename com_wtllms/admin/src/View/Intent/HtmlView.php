<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Intent;

defined('_JEXEC') or die;

use Joomla\CMS\Form\Form;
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

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_INTENT_EDIT'), 'list');
        ToolbarHelper::apply('intent.apply');
        ToolbarHelper::save('intent.save');
        ToolbarHelper::cancel('intent.cancel');

        $this->getDocument()->getWebAssetManager()->useScript('form.validate');

        parent::display($tpl);
    }
}
