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

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Profile controller.
 *
 * @since  1.0.0
 */
final class ProfileController extends FormController
{
    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_PROFILE';

    /**
     * The view item.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_item = 'profile';

    /**
     * The view list.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_list = 'profile';

    /**
     * Get the redirect url to item.
     *
     * @param   mixed  $recordId          The record id.
     * @param   mixed  $urlVar            The url var.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    protected function getRedirectUrlToItem($recordId = null, $urlVar = 'id'): string
    {
        return Route::_('index.php?option=com_wtllms&view=profile&id=1', false);
    }

    /**
     * Get the redirect url to list.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    protected function getRedirectUrlToList(): string
    {
        return Route::_('index.php?option=com_wtllms&view=profile&id=1', false);
    }
}
