<?php

namespace Webtolk\Component\Wtllms\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Webtolk\Component\Wtllms\Administrator\Service\ComponentLogService;

class IntentModel extends AdminModel
{
    use DebugErrorAwareTrait;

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

    protected $text_prefix = 'COM_WTLLMS_INTENT';

    public function getForm($data = [], $loadData = true): Form|bool
    {
        $form = $this->loadForm('com_wtllms.intent', 'intent', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    public function save($data): bool
    {
        $result = parent::save($data);

        if ($result) {
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_INTENT_SAVED'), ['id' => (int) $this->getState($this->getName() . '.id')]);
        }

        return $result;
    }

    public function getApiData(int $id): array|false
    {
        $item = parent::getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_INTENT_NOT_FOUND'));

            return false;
        }

        return [
            'id' => (int) $item->id,
            'intent_key' => (string) ($item->intent_key ?? ''),
            'title' => (string) ($item->title ?? ''),
            'category' => (string) ($item->category ?? ''),
            'user_questions' => $this->splitLines((string) ($item->user_questions ?? '')),
            'priority' => (string) ($item->priority ?? ''),
            'notes' => (string) ($item->notes ?? ''),
            'state' => (int) ($item->state ?? 0),
            'ordering' => (int) ($item->ordering ?? 0),
        ];
    }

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

    public function deleteApi(int $id): bool
    {
        if ($this->getApiData($id) === false) {
            return false;
        }

        $pks = [$id];
        $result = $this->delete($pks);

        if ($result) {
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_REST_INTENT_DELETED'), ['id' => $id]);
        }

        return $result;
    }

    protected function loadFormData(): mixed
    {
        $data = Factory::getApplication()->getUserState('com_wtllms.edit.intent.data', []);

        if (empty($data)) {
            $data = $this->getItem();
        }

        $this->preprocessData('com_wtllms.intent', $data);

        return $data;
    }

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

        $table->modified = $date->toSql();
        $table->modified_by = $user->id;
    }

    private function getApiStorageData(int $id): array|false
    {
        $item = parent::getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_INTENT_NOT_FOUND'));

            return false;
        }

        return [
            'id' => (int) $item->id,
            'intent_key' => (string) ($item->intent_key ?? ''),
            'title' => (string) ($item->title ?? ''),
            'category' => (string) ($item->category ?? ''),
            'user_questions' => (string) ($item->user_questions ?? ''),
            'priority' => (string) ($item->priority ?? ''),
            'notes' => (string) ($item->notes ?? ''),
            'state' => (int) ($item->state ?? 0),
            'ordering' => (int) ($item->ordering ?? 0),
        ];
    }

    private function normalizeApiValue(string $field, mixed $value): mixed
    {
        return match ($field) {
            'user_questions' => implode("\n", $this->splitLines(is_array($value) ? implode("\n", $value) : (string) $value)),
            'state', 'ordering' => (int) $value,
            default => (string) $value,
        };
    }

    private function splitLines(string $value): array
    {
        $parts = preg_split('/\r\n|\r|\n/', $value) ?: [];
        $parts = array_map(static fn($item) => trim((string) $item), $parts);

        return array_values(array_filter($parts, static fn($item) => $item !== ''));
    }
}
