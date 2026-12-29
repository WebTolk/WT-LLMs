<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.wtllmsadminmenu
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Webtolk\Plugin\System\WtllmsAdminMenu\Extension\WtllmsAdminMenu;

\defined('_JEXEC') or die;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            static function (Container $container): WtllmsAdminMenu {
                $config = (array) PluginHelper::getPlugin('system', 'wtllmsadminmenu');

                // Joomla 5.0-5.2 require the dispatcher. From 5.3 CMSPlugin takes only the configuration.
                $plugin = version_compare(JVERSION, '5.3.0', '<')
                    ? new WtllmsAdminMenu($container->get(DispatcherInterface::class), $config)
                    : new WtllmsAdminMenu($config);
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
