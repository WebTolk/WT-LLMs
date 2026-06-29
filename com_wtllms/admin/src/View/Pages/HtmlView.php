<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Pages;

defined('_JEXEC') or die;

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

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_PAGES'), 'file-alt');
        ToolbarHelper::addNew('page.add');
        ToolbarHelper::editList('page.edit');
        ToolbarHelper::publish('pages.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('pages.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('', 'pages.delete');

        parent::display($tpl);
    }
}
