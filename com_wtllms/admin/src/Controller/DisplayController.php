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

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\MVC\View\ViewInterface;

final class DisplayController extends BaseController
{
    protected $default_view = 'main';

    public function display($cachable = false, $urlparams = []): static
    {
        $input = $this->app->getInput();

        if ($input->getCmd('view', '') === '') {
            $input->set('view', 'main');
        }

        $view = $input->getCmd('view');

        if (in_array($view, ['document', 'llmstxt', 'llmsfull', 'llmsjson', 'profile', 'import', 'intent', 'page'], true) && $input->getCmd('layout', '') !== 'modal') {
            $input->set('layout', $input->getCmd('layout', 'edit'));
            $input->set('id', $input->getInt('id', in_array($view, ['document', 'llmstxt', 'llmsfull', 'llmsjson', 'profile', 'import'], true) ? 1 : 0));
        }

        return parent::display($cachable, $urlparams);
    }

    protected function prepareViewModel(ViewInterface $view): void
    {
        $viewName = $view->getName();

        if (in_array($viewName, ['main', 'document', 'llmstxt', 'llmsfull', 'llmsjson'], true)) {
            if ($model = $this->getModel('Document', '', ['base_path' => $this->basePath])) {
                $view->setModel($model, true);
            }

            return;
        }

        parent::prepareViewModel($view);
    }
}
