<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Intent;

defined('_JEXEC') or die;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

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
     * The form instance.
     *
     * @var    Form
     * @since  1.0.0
     */
    public Form $form;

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
        $model = $this->getModel();
        $this->item = $model->getItem();
        $this->form = $model->getForm();
        $canDo = ContentHelper::getActions('com_wtllms');
        $canSave = (int) ($this->item->id ?? 0) > 0 ? $canDo->get('core.edit') : $canDo->get('core.create');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_INTENT_EDIT'), 'list');

        if ($canSave) {
            ToolbarHelper::apply('intent.apply');
            ToolbarHelper::save('intent.save');
        }

        ToolbarHelper::cancel('intent.cancel');

        $this->getDocument()->getWebAssetManager()->useScript('form.validate');

        parent::display($tpl);
    }
}
