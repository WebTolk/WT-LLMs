<?php

namespace Webtolk\Component\Wtllms\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Versioning\VersionableModelTrait;
use Webtolk\Component\Wtllms\Administrator\Service\ComponentLogService;
use Webtolk\Component\Wtllms\Administrator\Service\PublicUrlService;
use Webtolk\Component\Wtllms\Administrator\Service\TxtBuilderService;

class LlmstxtModel extends AdminModel
{
    use DebugErrorAwareTrait;
    use VersionableModelTrait;

    public $typeAlias = 'com_wtllms.llmstxt';

    protected $text_prefix = 'COM_WTLLMS_LLMSTXT';

    protected function populateState(): void
    {
        parent::populateState();
        $id = Factory::getApplication()->getInput()->getInt('id', 1);
        $this->setState('llmstxt.id', $id > 0 ? $id : 1);
    }

    public function getForm($data = [], $loadData = true): Form|bool
    {
        $form = $this->loadForm('com_wtllms.llmstxt', 'llmstxt', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    public function save($data): bool
    {
        $data['id']    = (int) ($data['id'] ?? 1) ?: 1;
        $data['title'] = trim((string) ($data['title'] ?? '')) ?: Text::_('COM_WTLLMS_MENU_LLMS_TXT');

        if (array_key_exists('last_generated_at', $data) && trim((string) $data['last_generated_at']) === '') {
            unset($data['last_generated_at']);
        }

        $saved = parent::save($data);

        if ($saved) {
            (new ComponentLogService($this->getDatabase()))->log(
                'llmstxt',
                'info',
                Text::_('COM_WTLLMS_LOG_REST_LLMS_TXT_SAVED'),
                ['id' => (int) ($data['id'] ?? 1)]
            );
        }

        return $saved;
    }

    public function getApiData(): object
    {
        $item = $this->getItem(1);

        if (!$item || empty($item->id)) {
            throw new \RuntimeException(Text::_('COM_WTLLMS_ERROR_LLMSTXT_NOT_FOUND'), 404);
        }

        $data = $this->getApiStorageData($item);
        $data['files'] = $this->getDashboardFiles($item);

        return (object) $data;
    }

    public function saveApi(array $data): object
    {
        $payload = ['id' => 1, 'title' => Text::_('COM_WTLLMS_MENU_LLMS_TXT')];

        if (array_key_exists('llms_txt', $data)) {
            $payload['llms_txt'] = (string) $data['llms_txt'];
        }

        if (!$this->save($payload)) {
            throw new \RuntimeException((string) $this->getError(), 500);
        }

        return $this->getApiData();
    }

    public function getLlmsTxtFileStatus(?object $item = null): array
    {
        return $this->getRootTextFileStatus('llms.txt', (new TxtBuilderService($this->getDatabase()))->buildLlmsTxt($item ?? (object) []));
    }

    public function getDashboardFiles(?object $item = null): array
    {
        $llmstxt = $item ?? $this->getItem($this->getState('llmstxt.id', 1));
        $fallbackGeneratedAt = is_object($llmstxt) ? trim((string) ($llmstxt->last_generated_at ?? '')) : '';
        $publicUrlService = new PublicUrlService();

        return [
            'llms_txt' => $this->getDashboardFileInfo('llms.txt', $publicUrlService->buildRootFileUrl('llms.txt'), $fallbackGeneratedAt),
            'llms_json' => $this->getDashboardFileInfo('llms.json', $publicUrlService->buildRootFileUrl('llms.json'), $fallbackGeneratedAt),
        ];
    }

    protected function loadFormData(): mixed
    {
        $data = Factory::getApplication()->getUserState('com_wtllms.edit.llmstxt.data', []);

        if (empty($data)) {
            $data = $this->getItem($this->getState('llmstxt.id', 1));
        }

        $this->preprocessData('com_wtllms.llmstxt', $data);

        return $data;
    }

    protected function prepareTable($table): void
    {
        $date = Factory::getDate()->toSql();
        $user = $this->getCurrentUser();

        $table->title = trim((string) ($table->title ?? '')) ?: Text::_('COM_WTLLMS_MENU_LLMS_TXT');

        if (empty($table->id)) {
            $table->created = $table->created ?: $date;
            $table->created_by = $table->created_by ?: $user->id;
        }

        $table->modified = $date;
        $table->modified_by = $user->id;
    }

    private function getRootTextFileStatus(string $fileName, string $expectedContent): array
    {
        $path = JPATH_ROOT . '/' . $fileName;
        $databaseBytes = strlen($expectedContent);

        if (!is_file($path)) {
            return [
                'file' => $fileName,
                'path' => $path,
                'exists' => false,
                'state' => 'missing',
                'label' => Text::_('COM_WTLLMS_FILE_STATUS_MISSING'),
                'mtime' => null,
                'size' => null,
                'database_bytes' => $databaseBytes,
                'file_bytes' => 0,
                'hash' => null,
            ];
        }

        $content = file_get_contents($path);

        if ($content === false) {
            return [
                'file' => $fileName,
                'path' => $path,
                'exists' => true,
                'state' => 'unreadable',
                'label' => Text::_('COM_WTLLMS_FILE_STATUS_UNREADABLE'),
                'mtime' => filemtime($path) ?: null,
                'size' => filesize($path) ?: 0,
                'database_bytes' => $databaseBytes,
                'file_bytes' => filesize($path) ?: 0,
                'hash' => null,
            ];
        }
        $expectedHash = hash('sha256', $expectedContent);
        $actualHash = hash('sha256', $content);
        $fileBytes = strlen($content);
        $isCurrent = hash_equals($expectedHash, $actualHash);

        return [
            'file' => $fileName,
            'path' => $path,
            'exists' => true,
            'state' => $isCurrent ? 'ok' : 'stale',
            'label' => Text::_($isCurrent ? 'COM_WTLLMS_FILE_STATUS_OK' : 'COM_WTLLMS_FILE_STATUS_STALE'),
            'mtime' => filemtime($path) ?: null,
            'size' => filesize($path) ?: 0,
            'database_bytes' => $databaseBytes,
            'file_bytes' => $fileBytes,
            'hash' => $actualHash,
        ];
    }

    private function getDashboardFileInfo(string $fileName, string $url, string $fallbackGeneratedAt = ''): array
    {
        $path = JPATH_ROOT . '/' . $fileName;
        $exists = is_file($path);
        $mtime = $exists ? (filemtime($path) ?: null) : null;
        $modified = $mtime ? Factory::getDate($mtime)->toSql() : '';

        return [
            'file' => $fileName,
            'path' => $path,
            'url' => $url,
            'exists' => $exists,
            'size' => $exists ? (filesize($path) ?: 0) : 0,
            'modified' => $modified ?: $fallbackGeneratedAt,
            'state' => $exists ? 'ok' : 'missing',
            'label' => Text::_($exists ? 'COM_WTLLMS_FILE_STATUS_OK' : 'COM_WTLLMS_FILE_STATUS_MISSING'),
        ];
    }

    private function getApiStorageData(object $item): array
    {
        return [
            'id' => (int) ($item->id ?? 1),
            'title' => (string) ($item->title ?? Text::_('COM_WTLLMS_MENU_LLMS_TXT')),
            'llms_txt' => (string) ($item->llms_txt ?? ''),
            'last_generated_at' => (string) ($item->last_generated_at ?? ''),
            'created' => (string) ($item->created ?? ''),
            'created_by' => (int) ($item->created_by ?? 0),
            'modified' => (string) ($item->modified ?? ''),
            'modified_by' => (int) ($item->modified_by ?? 0),
        ];
    }
}
