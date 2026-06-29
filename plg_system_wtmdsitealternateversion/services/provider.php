<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.wtmdsitealternateversion
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Webtolk\Plugin\System\WtMdSiteAlternateVersion\Extension\WtMdSiteAlternateVersion;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            static function (Container $container): PluginInterface {
                $plugin = new WtMdSiteAlternateVersion(
                    (array) PluginHelper::getPlugin('system', 'wtmdsitealternateversion'),
                    $container->get(CacheControllerFactoryInterface::class)
                );

                $plugin->setApplication(Factory::getApplication());
                $plugin->setDispatcher($container->get(DispatcherInterface::class));

                return $plugin;
            }
        );
    }
};
