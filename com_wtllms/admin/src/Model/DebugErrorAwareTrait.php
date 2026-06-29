<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;

trait DebugErrorAwareTrait
{
    public function setError($error)
    {
        $result = parent::setError($error);

        if (defined('JDEBUG') && JDEBUG) {
            Factory::getApplication()->enqueueMessage((string) $error, 'warning');
        }

        return $result;
    }
}
