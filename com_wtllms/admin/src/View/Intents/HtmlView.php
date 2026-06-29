<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Intents;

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

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_INTENTS'), 'list');
        ToolbarHelper::addNew('intent.add');
        ToolbarHelper::editList('intent.edit');
        ToolbarHelper::publish('intents.publish', 'JTOOLBAR_PUBLISH', true);
        ToolbarHelper::unpublish('intents.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        ToolbarHelper::deleteList('', 'intents.delete');

        parent::display($tpl);
    }
}
