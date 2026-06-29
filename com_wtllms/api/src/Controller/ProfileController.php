<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Webtolk\Component\Wtllms\Administrator\Model\ProfileModel;

final class ProfileController extends AbstractApiController
{
    protected $default_view = 'profile';

    public function display($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var ProfileModel $model */
        $model = $this->getAdministratorModel('Profile', ProfileModel::class);
        $this->sendJson(['data' => $model->getApiData()]);

        return $this;
    }

    public function edit(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var ProfileModel $model */
        $model = $this->getAdministratorModel('Profile', ProfileModel::class);

        if (!$model->saveApi($this->getJsonInput())) {
            $this->failJson($this->getModelError($model), 400);
        }

        $this->sendJson(['data' => $model->getApiData()]);
    }
}
