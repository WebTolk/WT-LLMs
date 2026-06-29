<?php

namespace Webtolk\Component\Wtllms\Administrator\View\Intents;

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

        ToolbarHelper::title(Text::_('COM_WTLLMS_MANAGER_INTENTS'), 'list');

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
