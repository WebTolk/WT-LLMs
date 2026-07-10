<?php

namespace Webtolk\Plugin\System\WtllmsAdminMenu\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Event\Menu\PreprocessMenuItemsEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Tree\NodeInterface;
use Joomla\Event\SubscriberInterface;

final class WtllmsAdminMenu extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    private const JSON_PARENT_LINK = 'index.php?option=com_wtllms&view=llmsjson';

    private const CHILD_LINKS = [
        'index.php?option=com_wtllms&view=intents',
        'index.php?option=com_wtllms&view=pages',
        'index.php?option=com_wtllms&view=import',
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

        $items = $event->getItems();
        $jsonItem = $this->findItemByLink($items, self::JSON_PARENT_LINK);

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
    private function findItemByLink(array $items, string $expectedLink): ?object
    {
        foreach ($items as $item) {
            if ($this->normalizeLink((string) ($item->link ?? '')) === $expectedLink) {
                return $item;
            }
        }

        return null;
    }

    private function isLlmsJsonChild(object $item): bool
    {
        return in_array($this->normalizeLink((string) ($item->link ?? '')), self::CHILD_LINKS, true);
    }

    private function normalizeLink(string $link): string
    {
        return str_replace('&amp;', '&', trim($link));
    }
}
