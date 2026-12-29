<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\QueryInterface;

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
    /**
     * Initialise the object.
     *
     * @param   array                 $config   The configuration options.
     * @param   ?MVCFactoryInterface  $factory  The component MVC factory.
     *
     * @since   1.0.0
     */
    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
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

        parent::__construct($config, $factory);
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
     * @return  QueryInterface  The list query.
     *
     * @since   1.0.0
     */
    protected function getListQuery(): QueryInterface
    {
        $db    = $this->getDatabase();
        $query = $db->createQuery()
            ->select($db->quoteName(['id', 'intent_key', 'title', 'category', 'user_questions', 'priority', 'notes', 'state', 'ordering']))
            ->from($db->quoteName('#__wtllms_intents'));

        $orderCol  = $this->getState('list.ordering', 'ordering');
        $orderDirn = strtolower((string) $this->getState('list.direction')) === 'desc' ? 'DESC' : 'ASC';
        $query->order($db->quoteName(in_array($orderCol, $this->filter_fields, true) ? $orderCol : 'ordering') . ' ' . $orderDirn);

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
