<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

use Joomla\CMS\Application\CMSWebApplicationInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\AdminModel;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Restore submitted form data before loading the stored record.
 *
 * @since  __DEPLOY_VERSION__
 */
abstract class RecordModel extends AdminModel
{
    protected function loadFormData(): mixed
    {
        $app  = Factory::getApplication();
        $name = $this->getName();
        $data = $app instanceof CMSWebApplicationInterface
            ? $app->getUserState('com_wtllms.edit.' . $name . '.data', [])
            : [];

        if (empty($data)) {
            $data = $this->getItem($this->getState($name . '.id'));
        }

        $this->preprocessData('com_wtllms.' . $name, $data);

        return $data;
    }
}
