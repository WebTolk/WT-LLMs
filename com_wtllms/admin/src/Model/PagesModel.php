<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

use Joomla\CMS\MVC\Model\ListModel;
use Webtolk\Component\Wtllms\Administrator\Trait\DebugErrorAwareTrait;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Pages model.
 *
 * @since  1.0.0
 */
class PagesModel extends ListModel
{
    use DebugErrorAwareTrait;

    /**
     * Initialise the object.
     *
     * @param   mixed  $config            The configuration options.
     *
     * @since   1.0.0
     */
    public function __construct($config = [])
    {
        $config['filter_fields'] = $config['filter_fields'] ?? [
            'id',
            'page_key',
            'title',
            'use_menu_item',
            'menu_item_id',
            'url',
            'page_type',
            'priority',
            'state',
            'ordering',
        ];

        parent::__construct($config);
    }

    /**
     * Populate State.
     *
     * @param   mixed  $ordering          The ordering column.
     * @param   mixed  $direction         The sort direction.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function populateState($ordering = 'ordering', $direction = 'asc'): void
    {
        parent::populateState($ordering, $direction);
    }

    /**
     * Get the list query.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    protected function getListQuery()
    {
        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select($db->quoteName(['id', 'page_key', 'title', 'use_menu_item', 'menu_item_id', 'url', 'summary', 'page_type', 'intent_ids', 'priority', 'is_primary', 'state', 'ordering']))
            ->from($db->quoteName('#__wtllms_pages'));

        $orderCol  = $this->state->get('list.ordering', 'ordering');
        $orderDirn = $this->state->get('list.direction', 'asc');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }

    /**
     * Get the api items.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function getApiItems(): array
    {
        $this->setState('list.start', 0);
        $this->setState('list.limit', 0);

        return array_map(
            static function ($item): array {
                $decodedIntentIds = json_decode((string) ($item->intent_ids ?? '[]'), true);

                return [
                    'id'            => (int) ($item->id ?? 0),
                    'page_key'      => (string) ($item->page_key ?? ''),
                    'title'         => (string) ($item->title ?? ''),
                    'use_menu_item' => (int) ($item->use_menu_item ?? 0),
                    'menu_item_id'  => (int) ($item->menu_item_id ?? 0),
                    'url'           => (string) ($item->url ?? ''),
                    'summary'       => (string) ($item->summary ?? ''),
                    'page_type'     => (string) ($item->page_type ?? ''),
                    'intent_ids'    => is_array($decodedIntentIds) ? array_map('intval', $decodedIntentIds) : [],
                    'priority'      => (string) ($item->priority ?? ''),
                    'is_primary'    => (int) ($item->is_primary ?? 0),
                    'state'         => (int) ($item->state ?? 0),
                    'ordering'      => (int) ($item->ordering ?? 0),
                ];
            },
            $this->getItems()
        );
    }
}
