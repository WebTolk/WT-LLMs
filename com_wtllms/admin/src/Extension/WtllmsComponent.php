<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Extension;

use Joomla\CMS\Extension\BootableExtensionInterface;
use Joomla\CMS\Extension\MVCComponent;
use Psr\Container\ContainerInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Wtllms component extension.
 *
 * @since  1.0.0
 */
final class WtllmsComponent extends MVCComponent implements BootableExtensionInterface
{
    /**
     * The container.
     *
     * @var    ?ContainerInterface
     * @since  1.0.0
     */
    private ?ContainerInterface $container = null;

    /**
     * Boot.
     *
     * @param   ContainerInterface  $container         The dependency injection container.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function boot(ContainerInterface $container): void
    {
        $this->container = $container;
    }

    /**
     * Get the container.
     *
     * @return  ContainerInterface  The resulting value.
     *
     * @since   1.0.0
     */
    public function getContainer(): ContainerInterface
    {
        if ($this->container === null) {
            throw new \RuntimeException(\Joomla\CMS\Language\Text::_('COM_WTLLMS_ERROR_CONTAINER_UNAVAILABLE'));
        }

        return $this->container;
    }
}
