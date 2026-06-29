<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Webservices.wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Plugin\WebServices\Wtllms\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Event\Application\BeforeApiRouteEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Joomla\Router\Route;

final class Wtllms extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeApiRoute' => 'onBeforeApiRoute',
        ];
    }

    public function onBeforeApiRoute(BeforeApiRouteEvent $event): void
    {
        $router = $event->getRouter();
        $defaults = ['component' => 'com_wtllms', 'public' => false];
        $publicDefaults = array_merge($defaults, ['public' => true]);

        $router->createCRUDRoutes('v1/wtllms/intents', 'intents', $defaults);
        $router->createCRUDRoutes('v1/wtllms/pages', 'pages', $defaults);

        $router->addRoutes([
            new Route(['GET'], 'v1/wtllms/profile', 'profile.display', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/profile', 'profile.edit', [], $defaults),
            new Route(['GET'], 'v1/wtllms/document', 'document.display', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/document', 'document.edit', [], $defaults),
            new Route(['POST'], 'v1/wtllms/document/generate', 'document.generate', [], $defaults),
            new Route(['GET'], 'v1/wtllms/import', 'import.display', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/import', 'import.edit', [], $defaults),
            new Route(['GET'], 'v1/wtllms/llms.json/schema', 'schema.display', [], $publicDefaults),
        ]);
    }
}
