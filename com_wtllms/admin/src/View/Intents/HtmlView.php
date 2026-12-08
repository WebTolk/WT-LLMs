<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Intents;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;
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
        $model            = $this->getModel();
        $this->items      = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state      = $model->getState();
        $canDo            = ContentHelper::getActions('com_wtllms');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_INTENTS'), 'list');

        if (Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wtllms')) {
            ToolbarHelper::preferences('com_wtllms');
        }

        if ($canDo->get('core.create')) {
            ToolbarHelper::addNew('intent.add');
        }

        if ($canDo->get('core.edit')) {
            ToolbarHelper::editList('intent.edit');
        }

        if ($canDo->get('core.edit.state')) {
            ToolbarHelper::publish('intents.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('intents.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        }

        if ($canDo->get('core.delete')) {
            ToolbarHelper::deleteList('', 'intents.delete');
        }

        parent::display($tpl);
    }
}
