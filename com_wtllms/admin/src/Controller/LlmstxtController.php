<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;

final class LlmstxtController extends FormController
{
    protected $text_prefix = 'COM_WTLLMS_LLMSTXT';
    protected $view_item = 'llmstxt';
    protected $view_list = 'llmstxt';

    protected function getRedirectToItemAppend($recordId = null, $urlVar = 'id'): string
    {
        return '&view=llmstxt&id=1';
    }

    protected function getRedirectToListAppend(): string
    {
        return '&view=llmstxt&id=1';
    }

    public function cancel($key = null): bool
    {
        $result = parent::cancel($key);
        $this->setRedirect(Route::_('index.php?option=com_wtllms&view=llmstxt&id=1', false));

        return $result;
    }
}
