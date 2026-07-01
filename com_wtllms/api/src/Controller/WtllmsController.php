<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Webtolk\Component\Wtllms\Administrator\Model\DocumentModel;
use Webtolk\Component\Wtllms\Administrator\Model\ImportModel;
use Webtolk\Component\Wtllms\Administrator\Model\IntentModel;
use Webtolk\Component\Wtllms\Administrator\Model\IntentsModel;
use Webtolk\Component\Wtllms\Administrator\Model\PageModel;
use Webtolk\Component\Wtllms\Administrator\Model\PagesModel;
use Webtolk\Component\Wtllms\Administrator\Model\ProfileModel;
use Webtolk\Component\Wtllms\Administrator\Service\SchemaDescriptorService;

final class WtllmsController extends AbstractApiController
{
    protected $default_view = 'wtllms';

    public function displayProfile($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var ProfileModel $model */
        $model = $this->getAdministratorModel('Profile', ProfileModel::class);
        $this->sendJson(['data' => $model->getApiData()]);

        return $this;
    }

    public function editProfile(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var ProfileModel $model */
        $model = $this->getAdministratorModel('Profile', ProfileModel::class);

        if (!$model->saveApi($this->getJsonInput())) {
            $this->failJson($this->getModelError($model), 400);
        }

        $this->sendJson(['data' => $model->getApiData()]);
    }

    public function displayDocument($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var DocumentModel $model */
        $model = $this->getAdministratorModel('Document', DocumentModel::class);
        $item = $model->getApiData();

        if ($item === false) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['data' => $item]);

        return $this;
    }

    public function editDocument(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var DocumentModel $model */
        $model = $this->getAdministratorModel('Document', DocumentModel::class);
        $savedId = $model->saveApi($this->getJsonInput());

        if ($savedId === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_DOCUMENT_NOT_FOUND') ? 404 : 400;
            $this->failJson($this->getModelError($model), $status);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item]);
    }

    public function displayImport($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var ImportModel $model */
        $model = $this->getAdministratorModel('Import', ImportModel::class);
        $this->sendJson(['data' => $model->getApiData()]);

        return $this;
    }

    public function editImport(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var ImportModel $model */
        $model = $this->getAdministratorModel('Import', ImportModel::class);
        $item = $model->saveApi($this->getJsonInput());

        if ($item === false) {
            $this->failJson($this->getModelError($model), 400);
        }

        $this->sendJson(['data' => $item]);
    }

    public function displayIntents($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var IntentsModel $model */
        $model = $this->getAdministratorModel('Intents', IntentsModel::class);
        $this->sendJson(['data' => $model->getApiItems()]);

        return $this;
    }

    public function displayIntent($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var IntentModel $model */
        $model = $this->getAdministratorModel('Intent', IntentModel::class);
        $item = $model->getApiData($this->requireId());

        if ($item === false) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['data' => $item]);

        return $this;
    }

    public function addIntent(): void
    {
        $this->assertAccess('core.create', 'JLIB_APPLICATION_ERROR_CREATE_RECORD_NOT_PERMITTED');

        /** @var IntentModel $model */
        $model = $this->getAdministratorModel('Intent', IntentModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), 0);

        if ($savedId === false) {
            $this->failJson($this->getModelError($model), 400);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item], 201);
    }

    public function editIntent(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var IntentModel $model */
        $model = $this->getAdministratorModel('Intent', IntentModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), $this->requireId());

        if ($savedId === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_INTENT_NOT_FOUND') ? 404 : 400;
            $this->failJson($this->getModelError($model), $status);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item]);
    }

    public function deleteIntent(): void
    {
        $this->assertAccess('core.delete', 'JLIB_APPLICATION_ERROR_DELETE_NOT_PERMITTED');

        /** @var IntentModel $model */
        $model = $this->getAdministratorModel('Intent', IntentModel::class);
        $id = $this->requireId();

        if (!$model->deleteApi($id)) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['success' => true, 'data' => ['id' => $id]]);
    }

    public function displayPages($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var PagesModel $model */
        $model = $this->getAdministratorModel('Pages', PagesModel::class);
        $this->sendJson(['data' => $model->getApiItems()]);

        return $this;
    }

    public function displayPage($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var PageModel $model */
        $model = $this->getAdministratorModel('Page', PageModel::class);
        $item = $model->getApiData($this->requireId());

        if ($item === false) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['data' => $item]);

        return $this;
    }

    public function addPage(): void
    {
        $this->assertAccess('core.create', 'JLIB_APPLICATION_ERROR_CREATE_RECORD_NOT_PERMITTED');

        /** @var PageModel $model */
        $model = $this->getAdministratorModel('Page', PageModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), 0);

        if ($savedId === false) {
            $this->failJson($this->getModelError($model), 400);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item], 201);
    }

    public function editPage(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var PageModel $model */
        $model = $this->getAdministratorModel('Page', PageModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), $this->requireId());

        if ($savedId === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_PAGE_NOT_FOUND') ? 404 : 400;
            $this->failJson($this->getModelError($model), $status);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item]);
    }

    public function deletePage(): void
    {
        $this->assertAccess('core.delete', 'JLIB_APPLICATION_ERROR_DELETE_NOT_PERMITTED');

        /** @var PageModel $model */
        $model = $this->getAdministratorModel('Page', PageModel::class);
        $id = $this->requireId();

        if (!$model->deleteApi($id)) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['success' => true, 'data' => ['id' => $id]]);
    }

    public function displaySchema($cachable = false, $urlparams = []): static
    {
        $this->sendJson((new SchemaDescriptorService())->getLlmsJsonAgentSchema());

        return $this;
    }
}
