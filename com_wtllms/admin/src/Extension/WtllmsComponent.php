<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\BootableExtensionInterface;
use Joomla\CMS\Extension\MVCComponent;
use Psr\Container\ContainerInterface;

final class WtllmsComponent extends MVCComponent implements BootableExtensionInterface
{
    private ?ContainerInterface $container = null;

    public function boot(ContainerInterface $container): void
    {
        $this->container = $container;
    }

    public function getContainer(): ContainerInterface
    {
        if ($this->container === null) {
            throw new \RuntimeException(\Joomla\CMS\Language\Text::_('COM_WTLLMS_ERROR_CONTAINER_UNAVAILABLE'));
        }

        return $this->container;
    }
}
