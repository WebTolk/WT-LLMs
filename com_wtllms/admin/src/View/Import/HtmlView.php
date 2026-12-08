<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Import;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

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
        $model      = $this->getModel();
        $this->item = $model->getItem();
        $this->form = $model->getForm();

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_IMPORT_EDIT'), 'upload');

        if (Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wtllms')) {
            ToolbarHelper::preferences('com_wtllms');
        }

        if (ContentHelper::getActions('com_wtllms')->get('core.edit')) {
            ToolbarHelper::apply('import.apply');
            ToolbarHelper::save('import.save');
        }

        $this->getDocument()->getWebAssetManager()->useScript('form.validate');

        parent::display($tpl);
    }
}
