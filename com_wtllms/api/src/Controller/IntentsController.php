<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Webtolk\Component\Wtllms\Administrator\Model\IntentModel;
use Webtolk\Component\Wtllms\Administrator\Model\IntentsModel;

final class IntentsController extends AbstractApiController
{
    protected $default_view = 'intents';

    public function displayList($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var IntentsModel $model */
        $model = $this->getAdministratorModel('Intents', IntentsModel::class);
        $this->sendJson(['data' => $model->getApiItems()]);

        return $this;
    }

    public function displayItem($cachable = false, $urlparams = []): static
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

    public function add(): void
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

    public function edit(): void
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

    public function delete(): void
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
}
