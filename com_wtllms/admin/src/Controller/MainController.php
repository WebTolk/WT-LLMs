<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\Database\DatabaseInterface;
use Webtolk\Component\Wtllms\Administrator\Service\GenerationService;

final class MainController extends BaseController
{
    public function generate(): void
    {
        $tokenMethod = Factory::getApplication()->getInput()->getMethod() === 'POST' ? 'post' : 'get';
        $this->checkToken($tokenMethod);

        $this->checkAccess();

        $service = new GenerationService(Factory::getContainer()->get(DatabaseInterface::class));
        $service->generate(1);

        $this->setMessage(Text::_('COM_WTLLMS_GENERATE_SUCCESS'));
        $this->setRedirect(Route::_('index.php?option=com_wtllms&view=main', false));
    }

    private function checkAccess(): void
    {
        if (!Factory::getApplication()->getIdentity()->authorise('wtllms.generate', 'com_wtllms')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
    }
}
