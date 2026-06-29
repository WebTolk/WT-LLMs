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

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Webtolk\Component\Wtllms\Administrator\Model\DocumentModel;

final class MainController extends BaseController
{
    public function generate(): void
    {
        $this->checkToken();

        if (!$this->app->getIdentity()->authorise('core.edit', 'com_wtllms')) {
            throw new NotAllowed('JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED', 403);
        }

        if (!$this->app->getIdentity()->authorise('wtllms.generate', 'com_wtllms')) {
            throw new NotAllowed('JERROR_ALERTNOAUTHOR', 403);
        }

        /** @var DocumentModel $model */
        $model = $this->getModel('Document', 'Administrator', ['base_path' => $this->basePath]);

        try {
            $result = $model->generateFiles(1);
            $this->setMessage(Text::sprintf('COM_WTLLMS_GENERATE_SUCCESS', $result['llms_txt'], $result['llms_full_txt'], $result['llms_json']));
        } catch (\Throwable $exception) {
            $this->setMessage($exception->getMessage(), 'error');
        }

        $this->setRedirect(Route::_('index.php?option=com_wtllms&view=main', false));
    }
}
