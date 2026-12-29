<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Webtolk\Component\Wtllms\Administrator\Model\LlmstxtModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Main controller.
 *
 * @since  1.0.0
 */
final class MainController extends BaseController
{
    /**
     * Generate.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function generate(): void
    {
        $this->checkToken('post');

        $this->checkAccess();

        $model = $this->getModel('Llmstxt');

        if (!$model instanceof LlmstxtModel) {
            throw new \RuntimeException(Text::_('JLIB_APPLICATION_ERROR_MODEL_CREATE'), 500);
        }

        $publicUrls = $model->generateFiles();

        $this->setMessage(Text::sprintf(
            'COM_WTLLMS_GENERATE_SUCCESS',
            $publicUrls['llms_txt'],
            $publicUrls['llms_json']
        ));
        $this->setRedirect(Route::_('index.php?option=com_wtllms&view=main', false));
    }

    /**
     * Check the access.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function checkAccess(): void
    {
        if (!$this->app->getIdentity()->authorise('wtllms.generate', 'com_wtllms')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
    }
}
