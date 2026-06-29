<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Versioning\VersionableModelTrait;
use Joomla\Event\Event;
use Joomla\Filesystem\File;
use RuntimeException;
use Webtolk\Component\Wtllms\Administrator\Service\ComponentLogService;
use Webtolk\Component\Wtllms\Administrator\Service\JsonBuilderService;
use Webtolk\Component\Wtllms\Administrator\Service\PublicUrlService;
use Webtolk\Component\Wtllms\Administrator\Service\TxtBuilderService;

class DocumentModel extends AdminModel
{
    use DebugErrorAwareTrait;
    use VersionableModelTrait;

    public $typeAlias = 'com_wtllms.document';

    protected $text_prefix = 'COM_WTLLMS_DOCUMENT';

    protected function populateState(): void
    {
        $app = Factory::getApplication();
        $id = $app->getInput()->getInt('id', 1);

        $this->setState('document.id', $id);
        $this->setState($this->getName() . '.id', $id);

        parent::populateState();
    }

    public function getForm($data = [], $loadData = true): Form|bool
    {
        $form = $this->loadForm('com_wtllms.document', 'document', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    public function save($data): bool
    {
        $data['id'] = (int) ($data['id'] ?? 1);

        if (empty($data['title'])) {
            $data['title'] = Text::_('COM_WTLLMS');
        }

        if (empty($data['alias'])) {
            $data['alias'] = ApplicationHelper::stringURLSafe($data['title']);
        }

        $data['state'] = (int) ($data['state'] ?? 1);
        $data['language'] = $data['language'] ?? '*';
        $data['llms_full_txt'] = '';

        foreach (['last_generated_at'] as $generatedField) {
            if (array_key_exists($generatedField, $data) && trim((string) $data[$generatedField]) === '') {
                unset($data[$generatedField]);
            }
        }

        return parent::save($data);
    }

    public function getApiData(int $id = 1): array|false
    {
        $item = parent::getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_DOCUMENT_NOT_FOUND'));

            return false;
        }

        return [
            'id' => (int) $item->id,
            'llms_txt' => (string) ($item->llms_txt ?? ''),
            'llms_full_txt' => $this->getLlmsFullTxtStubContent(),
            'modified' => (string) ($item->modified ?? ''),
            'last_generated_at' => (string) ($item->last_generated_at ?? ''),
        ];
    }

    public function saveApi(array $data, int $id = 1): int|false
    {
        if (!array_key_exists('llms_txt', $data) && !array_key_exists('content', $data)) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_REST_LLMS_TXT_REQUIRED'));

            return false;
        }

        $payload = $this->getApiStorageData($id);

        if ($payload === false) {
            return false;
        }

        $payload['llms_txt'] = (string) ($data['llms_txt'] ?? $data['content']);

        if (!$this->save($payload)) {
            return false;
        }

        $savedId = (int) $this->getState($this->getName() . '.id');
        (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_REST_LLMS_TXT_SAVED'), ['id' => $savedId]);

        return $savedId;
    }

    public function generateApiDocument(): array|false
    {
        try {
            $paths = $this->generateFiles(1);
        } catch (\Throwable $exception) {
            $this->setError($exception->getMessage());

            return false;
        }

        $item = $this->getApiData(1);

        if ($item === false) {
            return false;
        }

        return [
            'id' => 1,
            'paths' => $paths,
            'last_generated_at' => $item['last_generated_at'],
        ];
    }

    public function generateFiles(int $id): array
    {
        $table = $this->getTable();

        if (!$table->load($id)) {
            throw new RuntimeException(Text::_('COM_WTLLMS_ERROR_DOCUMENT_NOT_FOUND'));
        }

        $llmsTxtPath = JPATH_ROOT . '/llms.txt';
        $llmsFullTxtPath = JPATH_ROOT . '/llms-full.txt';
        $llmsJsonPath = JPATH_ROOT . '/llms.json';

        $logger = new ComponentLogService();
        $txtBuilder = new TxtBuilderService($this->getDatabase());
        $this->writeTextFile($llmsTxtPath, $txtBuilder->buildLlmsTxt($table));
        $this->writeTextFile($llmsFullTxtPath, $txtBuilder->buildLlmsFullTxt($table));
        $jsonBuilder = new JsonBuilderService($this->getDatabase(), $logger);
        $this->writeTextFile($llmsJsonPath, $jsonBuilder->encode($jsonBuilder->buildDocument($table)));
        $publicUrls = (new PublicUrlService())->buildGeneratedFilesUrls();

        $table->last_generated_at = Factory::getDate()->toSql();
        $table->store();
        $logger->info(Text::_('COM_WTLLMS_LOG_ROOT_FILES_GENERATED'), ['id' => $id, 'llms_json' => $llmsJsonPath]);
        Factory::getApplication()->getDispatcher()->dispatch(
            'onWtllmsAfterGenerateJson',
            new Event('onWtllmsAfterGenerateJson', ['context' => 'com_wtllms.llmsjson', 'document' => $table, 'result' => $publicUrls])
        );

        return $publicUrls;
    }

    public function getLlmsTxtFileStatus(?object $item = null): array
    {
        return $this->getRootTextFileStatus('llms.txt', (new TxtBuilderService($this->getDatabase()))->buildLlmsTxt($item ?? (object) []));
    }

    public function getLlmsFullTxtFileStatus(?object $item = null): array
    {
        return $this->getRootTextFileStatus('llms-full.txt', (new TxtBuilderService($this->getDatabase()))->buildLlmsFullTxt($item ?? (object) []));
    }

    public function getLlmsFullTxtStubContent(): string
    {
        return (new TxtBuilderService($this->getDatabase()))->buildLlmsFullTxt((object) []);
    }

    public function getDashboardFiles(?object $item = null): array
    {
        $document = $item ?? $this->getItem($this->getState('document.id', 1));
        $fallbackGeneratedAt = is_object($document) ? trim((string) ($document->last_generated_at ?? '')) : '';
        $publicUrlService = new PublicUrlService();

        return [
            'llms_txt' => $this->getDashboardFileInfo('llms.txt', $publicUrlService->buildRootFileUrl('llms.txt'), $fallbackGeneratedAt),
            'llms_full_txt' => [
                'filename' => 'llms-full.txt',
                'url' => '',
                'path' => JPATH_ROOT . '/llms-full.txt',
                'status' => 'planned',
                'size_bytes' => null,
                'generated_at' => '',
            ],
            'llms_json' => $this->getDashboardFileInfo('llms.json', $publicUrlService->buildRootFileUrl('llms.json'), $fallbackGeneratedAt),
        ];
    }

    private function getRootTextFileStatus(string $filename, string $databaseContent): array
    {
        $path = JPATH_ROOT . '/' . $filename;
        $status = [
            'state' => 'missing',
            'path' => $path,
            'database_bytes' => strlen($databaseContent),
            'database_sha1' => sha1($databaseContent),
            'file_bytes' => null,
            'file_sha1' => null,
        ];

        if (!is_file($path)) {
            return $status;
        }

        if (!is_readable($path)) {
            $status['state'] = 'unreadable';

            return $status;
        }

        $fileContent = file_get_contents($path);

        if (!is_string($fileContent)) {
            $status['state'] = 'unreadable';

            return $status;
        }

        $status['file_bytes'] = strlen($fileContent);
        $status['file_sha1'] = sha1($fileContent);
        $status['state'] = $fileContent === $databaseContent ? 'in_sync' : 'different';

        return $status;
    }

    private function getDashboardFileInfo(string $filename, string $url, string $fallbackGeneratedAt): array
    {
        $path = JPATH_ROOT . '/' . $filename;
        $status = 'missing';
        $sizeBytes = null;
        $generatedAt = $fallbackGeneratedAt;

        if (is_file($path)) {
            if (is_readable($path)) {
                $status = 'ready';
                $size = filesize($path);
                $modifiedTime = filemtime($path);
                $sizeBytes = $size !== false ? (int) $size : null;
                $generatedAt = $modifiedTime !== false ? date(DATE_ATOM, (int) $modifiedTime) : $fallbackGeneratedAt;
            } else {
                $status = 'unreadable';
            }
        }

        return [
            'filename' => $filename,
            'url' => $url,
            'path' => $path,
            'status' => $status,
            'size_bytes' => $sizeBytes,
            'generated_at' => $generatedAt,
        ];
    }

    private function getApiStorageData(int $id): array|false
    {
        $item = parent::getItem($id);

        if (!$item || (int) ($item->id ?? 0) !== $id) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_DOCUMENT_NOT_FOUND'));

            return false;
        }

        return [
            'id' => (int) $item->id,
            'title' => (string) ($item->title ?? Text::_('COM_WTLLMS')),
            'alias' => (string) ($item->alias ?? ''),
            'state' => (int) ($item->state ?? 1),
            'language' => (string) ($item->language ?? '*'),
            'llms_txt' => (string) ($item->llms_txt ?? ''),
            'llms_full_txt' => $this->getLlmsFullTxtStubContent(),
            'last_generated_at' => (string) ($item->last_generated_at ?? ''),
        ];
    }

    protected function loadFormData(): mixed
    {
        $data = $this->getItem($this->getState('document.id', 1));

        $this->preprocessData('com_wtllms.document', $data);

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

    private function writeTextFile(string $path, string $content): void
    {
        if (!File::write($path, $content)) {
            throw new RuntimeException(Text::sprintf('COM_WTLLMS_ERROR_FILE_WRITE_FAILED', $path));
        }
    }

}
