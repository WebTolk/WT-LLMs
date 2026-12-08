<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Trait;

use Joomla\CMS\Factory;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Debug Error Aware Trait trait.
 *
 * @since  1.0.0
 */
trait DebugErrorAwareTrait
{
    /**
     * Set the error.
     *
     * @param   mixed  $error             The error value.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function setError($error): void
    {
        parent::setError($error);

        if (defined('JDEBUG') && JDEBUG) {
            Factory::getApplication()->enqueueMessage((string) $error, 'warning');
        }
    }
}
