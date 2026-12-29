<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Intents;

use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Pagination\Pagination;
use Webtolk\Component\Wtllms\Administrator\Model\IntentsModel;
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
        /** @var IntentsModel $model */
        $model            = $this->getModel();
        $this->items      = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state      = $model->getState();
        $canDo            = ContentHelper::getActions('com_wtllms');

        $toolbar = $this->createToolbar('COM_WTLLMS_MANAGER_INTENTS', 'list');

        if ($canDo->get('core.create')) {
            $toolbar->addNew('intent.add');
        }

        if ($canDo->get('core.edit')) {
            $toolbar->edit('intent.edit')->listCheck(true);
        }

        if ($canDo->get('core.edit.state')) {
            $toolbar->publish('intents.publish')->listCheck(true);
            $toolbar->unpublish('intents.unpublish')->listCheck(true);
        }

        if ($canDo->get('core.delete')) {
            $toolbar->standardButton('delete', 'JTOOLBAR_DELETE', 'intents.delete')->listCheck(true);
        }

        $this->getDocument()->getWebAssetManager()->useScript('multiselect');
        $this->getDocument()->addScriptOptions('js-multiselect', ['formName' => 'adminForm']);

        parent::display($tpl);
    }
}
