<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Webtolk\Plugin\WebServices\Wtllms\Extension\Wtllms;

\defined('_JEXEC') or die;

return new class () implements ServiceProviderInterface {
    /**
     * Register.
     *
     * @param   Container  $container         The dependency injection container.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            static function (Container $container): PluginInterface {
                $plugin = new Wtllms((array) PluginHelper::getPlugin('webservices', 'wtllms'));
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
