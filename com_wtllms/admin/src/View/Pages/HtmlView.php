<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Pages;

use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Pagination\Pagination;
use Webtolk\Component\Wtllms\Administrator\Model\PagesModel;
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
     * The list items.
     *
     * @var    array
     * @since  1.0.0
     */
    public array $items = [];

    /**
     * The list pagination.
     *
     * @var    Pagination
     * @since  1.0.0
     */
    public Pagination $pagination;

    /**
     * The model state.
     *
     * @var    object
     * @since  1.0.0
     */
    public object $state;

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
        /** @var PagesModel $model */
        $model            = $this->getModel();
        $this->items      = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state      = $model->getState();
        $canDo            = ContentHelper::getActions('com_wtllms');

        $toolbar = $this->createToolbar('COM_WTLLMS_MANAGER_PAGES', 'file-alt');

        if ($canDo->get('core.create')) {
            $toolbar->addNew('page.add');
        }

        if ($canDo->get('core.edit')) {
            $toolbar->edit('page.edit')->listCheck(true);
        }

        if ($canDo->get('core.edit.state')) {
            $toolbar->publish('pages.publish')->listCheck(true);
            $toolbar->unpublish('pages.unpublish')->listCheck(true);
        }

        if ($canDo->get('core.delete')) {
            $toolbar->standardButton('delete', 'JTOOLBAR_DELETE', 'pages.delete')->listCheck(true);
        }

        $this->getDocument()->getWebAssetManager()->useScript('multiselect');
        $this->getDocument()->addScriptOptions('js-multiselect', ['formName' => 'adminForm']);

        parent::display($tpl);
    }
}
