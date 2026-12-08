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
 * Import model.
 *
 * @since  1.0.0
 */
class ImportModel extends AdminModel
{
    use DebugErrorAwareTrait;

    /**
     * The fields accepted by the REST API.
     *
     * @var    array
     * @since  1.0.0
     */
    private const API_FIELDS = [
        'raw_json_override',
        'raw_json',
    ];

    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_IMPORT';

    /**
     * Populate State.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function populateState(): void
    {
        $this->setState('import.id', 1);
        $this->setState($this->getName() . '.id', 1);

        parent::populateState();
    }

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
        $form = $this->loadForm('com_wtllms.import', 'import', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    /**
     * Get the table.
     *
     * @param   mixed  $name              The resource name.
     * @param   mixed  $prefix            The prefix.
     * @param   mixed  $options           The additional options.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    public function getTable($name = 'Profile', $prefix = 'Administrator', $options = [])
    {
        return parent::getTable($name, $prefix, $options);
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
        return parent::getItem($pk ?: 1);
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
        $data['id']                = 1;
        $data['raw_json_override'] = (int) ($data['raw_json_override'] ?? 0);

        if ($data['raw_json_override'] === 1 && trim((string) ($data['raw_json'] ?? '')) !== '') {
            json_decode((string) $data['raw_json']);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->setError(sprintf('%s is not valid JSON: %s', 'raw_json', json_last_error_msg()));

                return false;
            }
        }

        $result = parent::save($data);

        if ($result) {
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_IMPORT_SAVED'), ['id' => 1]);
        }

        return $result;
    }

    /**
     * Get the api data.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function getApiData(): array
    {
        $item = $this->getItem(1) ?: (object) [];

        return [
            'id'                => 1,
            'raw_json_override' => (int) ($item->raw_json_override ?? 0),
            'raw_json'          => (string) ($item->raw_json ?? ''),
            'modified'          => (string) ($item->modified ?? ''),
        ];
    }

    /**
     * Save the api.
     *
     * @param   array  $data              The submitted data.
     *
     * @return  array|false  The resulting value.
     *
     * @since   1.0.0
     */
    public function saveApi(array $data): array|false
    {
        $writable = array_intersect_key($data, array_flip(self::API_FIELDS));

        if ($writable === []) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_REST_NO_WRITABLE_FIELDS'));

            return false;
        }

        $payload       = (array) ($this->getItem(1) ?: (object) []);
        $payload['id'] = 1;

        foreach ($writable as $field => $value) {
            $payload[$field] = $field === 'raw_json_override' ? (int) $value : (string) $value;
        }

        if (!$this->save($payload)) {
            return false;
        }

        return $this->getApiData();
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
        $data = Factory::getApplication()->getUserState('com_wtllms.edit.import.data', []);

        if (empty($data)) {
            $data = $this->getItem(1);
        }

        $this->preprocessData('com_wtllms.import', $data);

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
}
