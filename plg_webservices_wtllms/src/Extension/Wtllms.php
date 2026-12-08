<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Webservices.wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Plugin\WebServices\Wtllms\Extension;

use Joomla\CMS\Event\Application\BeforeApiRouteEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Joomla\Router\Route;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Wtllms implementation.
 *
 * @since  1.0.0
 */
final class Wtllms extends CMSPlugin implements SubscriberInterface
{
    /**
     * Get the subscribed events.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeApiRoute' => 'onBeforeApiRoute',
        ];
    }

    /**
     * Handle the Before Api Route event.
     *
     * @param   BeforeApiRouteEvent  $event             The event.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function onBeforeApiRoute(BeforeApiRouteEvent $event): void
    {
        $router         = $event->getRouter();
        $defaults       = ['component' => 'com_wtllms', 'public' => false];
        $publicDefaults = array_merge($defaults, ['public' => true]);

        $router->addRoutes([
            new Route(['GET'], 'v1/wtllms/profile', 'wtllms.displayProfile', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/profile', 'wtllms.editProfile', [], $defaults),
            new Route(['GET'], 'v1/wtllms/llmstxt', 'wtllms.displayLlmstxt', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/llmstxt', 'wtllms.editLlmstxt', [], $defaults),
            new Route(['GET'], 'v1/wtllms/import', 'wtllms.displayImport', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/import', 'wtllms.editImport', [], $defaults),
            new Route(['GET'], 'v1/wtllms/intents', 'wtllms.displayIntents', [], $defaults),
            new Route(['GET'], 'v1/wtllms/intents/:id', 'wtllms.displayIntent', ['id' => '(\d+)'], $defaults),
            new Route(['POST'], 'v1/wtllms/intents', 'wtllms.addIntent', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/intents/:id', 'wtllms.editIntent', ['id' => '(\d+)'], $defaults),
            new Route(['DELETE'], 'v1/wtllms/intents/:id', 'wtllms.deleteIntent', ['id' => '(\d+)'], $defaults),
            new Route(['GET'], 'v1/wtllms/pages', 'wtllms.displayPages', [], $defaults),
            new Route(['GET'], 'v1/wtllms/pages/:id', 'wtllms.displayPage', ['id' => '(\d+)'], $defaults),
            new Route(['POST'], 'v1/wtllms/pages', 'wtllms.addPage', [], $defaults),
            new Route(['PATCH'], 'v1/wtllms/pages/:id', 'wtllms.editPage', ['id' => '(\d+)'], $defaults),
            new Route(['DELETE'], 'v1/wtllms/pages/:id', 'wtllms.deletePage', ['id' => '(\d+)'], $defaults),
            new Route(['POST'], 'v1/wtllms/generate', 'wtllms.generateFiles', [], $defaults),
            new Route(['GET'], 'v1/wtllms/llmsjson/schema', 'wtllms.displaySchema', [], $publicDefaults),
        ]);
    }
}
