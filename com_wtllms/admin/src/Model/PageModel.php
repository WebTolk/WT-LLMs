<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Webtolk\Component\Wtllms\Administrator\Service\ComponentLogService;
use Webtolk\Component\Wtllms\Administrator\Trait\DebugErrorAwareTrait;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Page model.
 *
 * @since  1.0.0
 */
class PageModel extends AdminModel
{
    use DebugErrorAwareTrait;

    /**
     * The fields accepted by the REST API.
     *
     * @var    array
     * @since  1.0.0
     */
    private const API_FIELDS = [
        'page_key',
        'title',
        'use_menu_item',
        'menu_item_id',
        'url',
        'summary',
        'page_type',
        'intent_ids',
        'priority',
        'is_primary',
        'state',
        'ordering',
    ];

    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_PAGE';

    /**
     * Get the form.
     *
     * @param   mixed  $data              The submitted data.
     * @param   mixed  $loadData          Whether to load form data.
     *
     * @return  Form|bool  The resulting value.
     *
     * @since   1.0.0
     */
    public function getForm($data = [], $loadData = true): Form|bool
    {
        $form = $this->loadForm('com_wtllms.page', 'page', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    /**
     * Get the item.
     *
     * @param   mixed  $pk                The pk.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    public function getItem($pk = null): mixed
    {
        $item = parent::getItem($pk);

        if ($item) {
            $item->intent_ids = $this->decodeIds((string) ($item->intent_ids ?? ''));
        }

        return $item;
    }

    /**
     * Save the submitted data.
     *
     * @param   mixed  $data              The submitted data.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    public function save($data): bool
    {
        $data['use_menu_item'] = (int) ($data['use_menu_item'] ?? 1);
        $data['menu_item_id']  = (int) ($data['menu_item_id'] ?? 0);

        if (isset($data['intent_ids']) && is_array($data['intent_ids'])) {
            $data['intent_ids'] = json_encode(array_map('intval', array_values($data['intent_ids'])), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $result = parent::save($data);

        if ($result) {
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_PAGE_SAVED'), ['id' => (int) $this->getState($this->getName() . '.id')]);
        }

        return $result;
    }

    /**
     * Get the api data.
     *
     * @param   integer  $id                The record identifier.
     *
     * @return  array|false  The resulting value.
     *
     * @since   1.0.0
     */
    public function getApiData(int $id): array|false
    {
        $item = $this->getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_PAGE_NOT_FOUND'));

            return false;
        }

        return [
            'id'            => (int) $item->id,
            'page_key'      => (string) ($item->page_key ?? ''),
            'title'         => (string) ($item->title ?? ''),
            'use_menu_item' => (int) ($item->use_menu_item ?? 0),
            'menu_item_id'  => (int) ($item->menu_item_id ?? 0),
            'url'           => (string) ($item->url ?? ''),
            'summary'       => (string) ($item->summary ?? ''),
            'page_type'     => (string) ($item->page_type ?? ''),
            'intent_ids'    => is_array($item->intent_ids ?? null) ? array_map('intval', $item->intent_ids) : [],
            'priority'      => (string) ($item->priority ?? ''),
            'is_primary'    => (int) ($item->is_primary ?? 0),
            'state'         => (int) ($item->state ?? 0),
            'ordering'      => (int) ($item->ordering ?? 0),
        ];
    }

    /**
     * Save the api.
     *
     * @param   array    $data              The submitted data.
     * @param   integer  $id                The record identifier.
     *
     * @return  integer|false  The resulting value.
     *
     * @since   1.0.0
     */
    public function saveApi(array $data, int $id = 0): int|false
    {
        $payload = $id > 0 ? $this->getApiStorageData($id) : [
            'use_menu_item' => 1,
            'menu_item_id'  => 0,
            'intent_ids'    => '[]',
            'priority'      => 'medium',
            'is_primary'    => 0,
            'state'         => 1,
            'ordering'      => 0,
        ];

        if ($payload === false) {
            return false;
        }

        $writable = array_intersect_key($data, array_flip(self::API_FIELDS));

        if ($writable === []) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_REST_NO_WRITABLE_FIELDS'));

            return false;
        }

        foreach ($writable as $field => $value) {
            $payload[$field] = $this->normalizeApiValue($field, $value);
        }

        if (!$this->validateApiLinkData($payload)) {
            return false;
        }

        if ($id > 0) {
            $payload['id'] = $id;
        }

        if (!$this->save($payload)) {
            return false;
        }

        return (int) $this->getState($this->getName() . '.id');
    }

    /**
     * Delete the api.
     *
     * @param   integer  $id                The record identifier.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    public function deleteApi(int $id): bool
    {
        if ($this->getApiData($id) === false) {
            return false;
        }

        $pks    = [$id];
        $result = $this->delete($pks);

        if ($result) {
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_REST_PAGE_DELETED'), ['id' => $id]);
        }

        return $result;
    }

    /**
     * Load the form data.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    protected function loadFormData(): mixed
    {
        $data = Factory::getApplication()->getUserState('com_wtllms.edit.page.data', []);

        if (empty($data)) {
            $data = $this->getItem();
        }

        $this->preprocessData('com_wtllms.page', $data);

        return $data;
    }

    /**
     * Prepare the table.
     *
     * @param   mixed  $table             The table instance.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function prepareTable($table): void
    {
        $date = Factory::getDate();
        $user = $this->getCurrentUser();

        if (empty($table->created)) {
            $table->created = $date->toSql();
        }

        if (empty($table->created_by)) {
            $table->created_by = $user->id;
        }

        $table->modified    = $date->toSql();
        $table->modified_by = $user->id;
    }

    /**
     * Decode the ids.
     *
     * @param   string  $json              The JSON value.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function decodeIds(string $json): array
    {
        $decoded = json_decode($json, true);

        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }

    /**
     * Get the api storage data.
     *
     * @param   integer  $id                The record identifier.
     *
     * @return  array|false  The resulting value.
     *
     * @since   1.0.0
     */
    private function getApiStorageData(int $id): array|false
    {
        $item = parent::getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_PAGE_NOT_FOUND'));

            return false;
        }

        return [
            'id'            => (int) $item->id,
            'page_key'      => (string) ($item->page_key ?? ''),
            'title'         => (string) ($item->title ?? ''),
            'use_menu_item' => (int) ($item->use_menu_item ?? 0),
            'menu_item_id'  => (int) ($item->menu_item_id ?? 0),
            'url'           => (string) ($item->url ?? ''),
            'summary'       => (string) ($item->summary ?? ''),
            'page_type'     => (string) ($item->page_type ?? ''),
            'intent_ids'    => (string) ($item->intent_ids ?? '[]'),
            'priority'      => (string) ($item->priority ?? ''),
            'is_primary'    => (int) ($item->is_primary ?? 0),
            'state'         => (int) ($item->state ?? 0),
            'ordering'      => (int) ($item->ordering ?? 0),
        ];
    }

    /**
     * Normalize the api value.
     *
     * @param   string  $field             The field name.
     * @param   mixed   $value             The value to process.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    private function normalizeApiValue(string $field, mixed $value): mixed
    {
        return match ($field) {
            'use_menu_item', 'menu_item_id', 'is_primary', 'state', 'ordering' => (int) $value,
            'intent_ids'                                                       => is_array($value)
                ? json_encode(array_map('intval', array_values($value)), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : (string) $value,
            default => (string) $value,
        };
    }

    /**
     * Validate Api Link Data.
     *
     * @param   array  $payload           The API payload.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    private function validateApiLinkData(array $payload): bool
    {
        $useMenuItem = (int) ($payload['use_menu_item'] ?? 0) === 1;

        if ($useMenuItem && (int) ($payload['menu_item_id'] ?? 0) <= 0) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_REST_MENU_ITEM_REQUIRED'));

            return false;
        }

        if (!$useMenuItem && trim((string) ($payload['url'] ?? '')) === '') {
            $this->setError(Text::_('COM_WTLLMS_ERROR_REST_URL_REQUIRED'));

            return false;
        }

        return true;
    }
}
