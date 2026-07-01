<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;

final class DocumentController extends FormController
{
    protected $text_prefix = 'COM_WTLLMS_DOCUMENT';

    protected $view_item = 'document';

    protected $view_list = 'document';

    public function apply($key = null, $urlVar = 'id'): void
    {
        if ($this->guardLlmsFullStubView()) {
            return;
        }

        parent::apply($key, $urlVar);
    }

    public function save($key = null, $urlVar = 'id'): void
    {
        if ($this->guardLlmsFullStubView()) {
            return;
        }

        parent::save($key, $urlVar);
    }

    protected function getRedirectUrlToItem($recordId = null, $urlVar = 'id'): string
    {
        return $this->getEditUrl((int) ($recordId ?: 1), $urlVar);
    }

    protected function getRedirectUrlToList(): string
    {
        return $this->getEditUrl(1);
    }

    private function getEditUrl(int $id, string $urlVar = 'id'): string
    {
        $view = $this->getActiveView();
        $append = parent::getRedirectToItemAppend($id, $urlVar);

        return Route::_('index.php?option=com_wtllms&view=' . $view . $append, false);
    }

    private function guardLlmsFullStubView(): bool
    {
        if ($this->getActiveView() !== 'llmsfull') {
            return false;
        }

        $this->setMessage(Text::_('COM_WTLLMS_LLMS_FULL_STUB_CONTROLLER_NOTICE'), 'warning');
        $this->setRedirect($this->getEditUrl(1));

        return true;
    }

    private function getActiveView(): string
    {
        $view = $this->app->getInput()->getCmd('view', 'llmstxt');

        return in_array($view, ['llmstxt', 'llmsfull', 'llmsjson'], true) ? $view : 'llmstxt';
    }
}
