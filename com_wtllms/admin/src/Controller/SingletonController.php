<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;
use Webtolk\Component\Wtllms\Administrator\Exception\RecordException;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * The profile, import and llms.txt forms always edit record 1.
 *
 * @since  __DEPLOY_VERSION__
 */
abstract class SingletonController extends FormController
{
    public function save($key = null, $urlVar = null): bool
    {
        try {
            return parent::save($key, $urlVar);
        } catch (RecordException $exception) {
            $data = $this->input->post->get('jform', [], 'array');
            $this->app->setUserState($this->option . '.edit.' . $this->context . '.data', $data);
            $this->setMessage($exception->getMessage(), 'error');
            $this->setRedirect(Route::_('index.php?option=com_wtllms&view=' . $this->view_item . '&id=1', false));

            return false;
        }
    }

    protected function getRedirectToItemAppend($recordId = null, $urlVar = 'id'): string
    {
        return '&id=1';
    }

    protected function getRedirectToListAppend(): string
    {
        return '&id=1';
    }
}
