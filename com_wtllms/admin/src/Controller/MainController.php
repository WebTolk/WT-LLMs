<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\Database\DatabaseInterface;
use Webtolk\Component\Wtllms\Administrator\Service\GenerationService;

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
        $tokenMethod = Factory::getApplication()->getInput()->getMethod() === 'POST' ? 'post' : 'get';
        $this->checkToken($tokenMethod);

        $this->checkAccess();

        $service    = new GenerationService(Factory::getContainer()->get(DatabaseInterface::class));
        $publicUrls = $service->generate(1);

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
        if (!Factory::getApplication()->getIdentity()->authorise('wtllms.generate', 'com_wtllms')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
    }
}
