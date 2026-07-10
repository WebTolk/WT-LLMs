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


    protected function prepareViewModel(ViewInterface $view): void
    {
        $viewName = $view->getName();

        if (in_array($viewName, ['main', 'llmstxt', 'llmsjson'], true)) {
            if ($model = $this->getModel('Llmstxt', '', ['base_path' => $this->basePath])) {
                $view->setModel($model, true);
            }

            return;
        }

        parent::prepareViewModel($view);
    }
}
