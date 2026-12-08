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
 * Intent model.
 *
 * @since  1.0.0
 */
class IntentModel extends AdminModel
{
    use DebugErrorAwareTrait;

    /**
     * The fields accepted by the REST API.
     *
     * @var    array
     * @since  1.0.0
     */
    private const API_FIELDS = [
        'intent_key',
        'title',
        'category',
        'user_questions',
        'priority',
        'notes',
        'state',
        'ordering',
    ];

    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_INTENT';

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
        $form = $this->loadForm('com_wtllms.intent', 'intent', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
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
        $result = parent::save($data);

        if ($result) {
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_INTENT_SAVED'), ['id' => (int) $this->getState($this->getName() . '.id')]);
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
        $item = parent::getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_INTENT_NOT_FOUND'));

            return false;
        }

        return [
            'id'             => (int) $item->id,
            'intent_key'     => (string) ($item->intent_key ?? ''),
            'title'          => (string) ($item->title ?? ''),
            'category'       => (string) ($item->category ?? ''),
            'user_questions' => $this->splitLines((string) ($item->user_questions ?? '')),
            'priority'       => (string) ($item->priority ?? ''),
            'notes'          => (string) ($item->notes ?? ''),
            'state'          => (int) ($item->state ?? 0),
            'ordering'       => (int) ($item->ordering ?? 0),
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
        $payload = $id > 0 ? $this->getApiStorageData($id) : ['priority' => 'medium', 'state' => 1, 'ordering' => 0];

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
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_REST_INTENT_DELETED'), ['id' => $id]);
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
        $data = Factory::getApplication()->getUserState('com_wtllms.edit.intent.data', []);

        if (empty($data)) {
            $data = $this->getItem();
        }

        $this->preprocessData('com_wtllms.intent', $data);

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
            $this->setError(Text::_('COM_WTLLMS_ERROR_INTENT_NOT_FOUND'));

            return false;
        }

        return [
            'id'             => (int) $item->id,
            'intent_key'     => (string) ($item->intent_key ?? ''),
            'title'          => (string) ($item->title ?? ''),
            'category'       => (string) ($item->category ?? ''),
            'user_questions' => (string) ($item->user_questions ?? ''),
            'priority'       => (string) ($item->priority ?? ''),
            'notes'          => (string) ($item->notes ?? ''),
            'state'          => (int) ($item->state ?? 0),
            'ordering'       => (int) ($item->ordering ?? 0),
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
            'user_questions'    => implode("\n", $this->splitLines(is_array($value) ? implode("\n", $value) : (string) $value)),
            'state', 'ordering' => (int) $value,
            default             => (string) $value,
        };
    }

    /**
     * Split the lines.
     *
     * @param   string  $value             The value to process.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function splitLines(string $value): array
    {
        $parts = preg_split('/\r\n|\r|\n/', $value) ?: [];
        $parts = array_map(static fn ($item) => trim((string) $item), $parts);

        return array_values(array_filter($parts, static fn ($item) => $item !== ''));
    }
}
