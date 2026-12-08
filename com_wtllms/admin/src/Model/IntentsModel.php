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
 * Intents model.
 *
 * @since  1.0.0
 */
class IntentsModel extends ListModel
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
            'intent_key',
            'title',
            'category',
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
            ->select($db->quoteName(['id', 'intent_key', 'title', 'category', 'user_questions', 'priority', 'notes', 'state', 'ordering']))
            ->from($db->quoteName('#__wtllms_intents'));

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
                $questions = preg_split('/\r\n|\r|\n/', (string) ($item->user_questions ?? '')) ?: [];
                $questions = array_map(static fn ($question) => trim((string) $question), $questions);

                return [
                    'id'             => (int) ($item->id ?? 0),
                    'intent_key'     => (string) ($item->intent_key ?? ''),
                    'title'          => (string) ($item->title ?? ''),
                    'category'       => (string) ($item->category ?? ''),
                    'user_questions' => array_values(array_filter($questions, static fn ($question) => $question !== '')),
                    'priority'       => (string) ($item->priority ?? ''),
                    'notes'          => (string) ($item->notes ?? ''),
                    'state'          => (int) ($item->state ?? 0),
                    'ordering'       => (int) ($item->ordering ?? 0),
                ];
            },
            $this->getItems()
        );
    }
}
