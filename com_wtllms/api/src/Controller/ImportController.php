<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Webtolk\Component\Wtllms\Administrator\Model\ImportModel;

final class ImportController extends AbstractApiController
{
    protected $default_view = 'import';

    public function display($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var ImportModel $model */
        $model = $this->getAdministratorModel('Import', ImportModel::class);
        $this->sendJson(['data' => $model->getApiData()]);

        return $this;
    }

    public function edit(): void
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
}
