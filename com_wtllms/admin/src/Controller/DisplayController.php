<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\MVC\View\ViewInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Display controller.
 *
 * @since  1.0.0
 */
final class DisplayController extends BaseController
{
    /**
     * The default view.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $default_view = 'main';


    /**
     * Prepare the view model.
     *
     * @param   ViewInterface  $view              The view.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function prepareViewModel(ViewInterface $view): void
    {
        $viewName = $view->getName();

        if (in_array($viewName, ['main', 'llmstxt', 'llmsjson'], true)) {
            $model = $this->getModel('Llmstxt', 'Administrator');

            if ($model && method_exists($view, 'setModel')) {
                $view->setModel($model, true);
            }

            return;
        }

        parent::prepareViewModel($view);
    }
}
