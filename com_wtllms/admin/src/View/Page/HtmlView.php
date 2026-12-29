<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Page;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Webtolk\Component\Wtllms\Administrator\Model\PageModel;
use Webtolk\Component\Wtllms\Administrator\View\AdministratorHtmlView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Html View implementation.
 *
 * @since  1.0.0
 */
final class HtmlView extends AdministratorHtmlView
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
        /** @var PageModel $model */
        $model      = $this->getModel();
        $this->item = $model->getItem();
        $this->form = $model->getForm();
        $canDo      = ContentHelper::getActions('com_wtllms');
        $canSave    = (int) ($this->item->id ?? 0) > 0 ? $canDo->get('core.edit') : $canDo->get('core.create');

        $toolbar = $this->createToolbar('COM_WTLLMS_MANAGER_PAGE_EDIT', 'file-alt');

        if ($canSave) {
            $toolbar->apply('page.apply');
            $toolbar->save('page.save');
        }

        $toolbar->cancel('page.cancel', 'JTOOLBAR_CANCEL');

        $this->getDocument()->getWebAssetManager()->useScript('keepalive')->useScript('form.validate');

        parent::display($tpl);
    }
}
