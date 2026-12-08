<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Plugin\System\WtllmsAdminMenu\Extension;

use Joomla\CMS\Event\Menu\PreprocessMenuItemsEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Tree\NodeInterface;
use Joomla\Event\SubscriberInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

final class WtllmsAdminMenu extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    private const JSON_PARENT_KEY = 'com_wtllms:llmsjson';

    private const CHILD_KEYS = [
        'com_wtllms:intents',
        'com_wtllms:pages',
        'com_wtllms:import',
    ];

    public static function getSubscribedEvents(): array
    {
        return [
            'onPreprocessMenuItems' => 'handlePreprocessMenuItems',
        ];
    }

    public function handlePreprocessMenuItems(PreprocessMenuItemsEvent $event): void
    {
        $app = $this->getApplication();

        if (!method_exists($app, 'isClient') || !$app->isClient('administrator')) {
            return;
        }

        $context = $event->getContext();

        if (!in_array($context, ['com_menus.administrator.module', 'administrator.module.mod_submenu'], true)) {
            return;
        }

        $items    = $event->getItems();
        $jsonItem = $this->findItemByKey($items, self::JSON_PARENT_KEY);

        if (!$jsonItem instanceof NodeInterface) {
            return;
        }

        $filtered = [];

        foreach ($items as $item) {
            if ($item === $jsonItem || !$this->isLlmsJsonChild($item)) {
                $filtered[] = $item;
                continue;
            }

            $jsonItem->addChild($item);
        }

        $event->updateItems($filtered);
    }

    /**
     * @param array<int, object> $items
     */
    private function findItemByKey(array $items, string $expectedKey): ?object
    {
        foreach ($items as $item) {
            if ($this->buildMenuKey((string) ($item->link ?? '')) === $expectedKey) {
                return $item;
            }
        }

        return null;
    }

    private function isLlmsJsonChild(object $item): bool
    {
        return in_array($this->buildMenuKey((string) ($item->link ?? '')), self::CHILD_KEYS, true);
    }

    private function buildMenuKey(string $link): string
    {
        $link  = html_entity_decode(trim($link), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $query = parse_url($link, PHP_URL_QUERY);

        if ($query === null && str_starts_with($link, 'option=')) {
            $query = $link;
        }

        if (!is_string($query) || $query === '') {
            return '';
        }

        parse_str($query, $params);

        $option = (string) ($params['option'] ?? '');
        $view   = (string) ($params['view'] ?? '');

        if ($option === '' || $view === '') {
            return '';
        }

        return $option . ':' . $view;
    }
}
