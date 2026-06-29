<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Pages;

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Toolbar\ToolbarHelper;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];

    public Pagination $pagination;

    public object $state;

    public function display($tpl = null): void
    {
        $model = $this->getModel();
        $this->items = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state = $model->getState();
        $canDo = ContentHelper::getActions('com_wtllms');

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_PAGES'), 'file-alt');

        if ($canDo->get('core.create')) {
            ToolbarHelper::addNew('page.add');
        }

        if ($canDo->get('core.edit')) {
            ToolbarHelper::editList('page.edit');
        }

        if ($canDo->get('core.edit.state')) {
            ToolbarHelper::publish('pages.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('pages.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        }

        if ($canDo->get('core.delete')) {
            ToolbarHelper::deleteList('', 'pages.delete');
        }

        parent::display($tpl);
    }
}
