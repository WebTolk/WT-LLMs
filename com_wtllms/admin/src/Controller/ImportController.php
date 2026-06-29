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

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;

final class ImportController extends FormController
{
    protected $text_prefix = 'COM_WTLLMS_IMPORT';

    protected $view_item = 'import';

    protected $view_list = 'import';

    protected function getRedirectUrlToItem($recordId = null, $urlVar = 'id'): string
    {
        return Route::_('index.php?option=com_wtllms&view=import&id=1', false);
    }

    protected function getRedirectUrlToList(): string
    {
        return Route::_('index.php?option=com_wtllms&view=import&id=1', false);
    }
}
