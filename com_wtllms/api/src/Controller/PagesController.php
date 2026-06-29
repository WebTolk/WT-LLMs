<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Webtolk\Component\Wtllms\Administrator\Model\PageModel;
use Webtolk\Component\Wtllms\Administrator\Model\PagesModel;

final class PagesController extends AbstractApiController
{
    protected $default_view = 'pages';

    public function displayList($cachable = false, $urlparams = []): static
    {
        $this->assertAccess('core.manage');

        /** @var PagesModel $model */
        $model = $this->getAdministratorModel('Pages', PagesModel::class);
        $this->sendJson(['data' => $model->getApiItems()]);

        return $this;
    }

    public function displayItem($cachable = false, $urlparams = []): static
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

    public function add(): void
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

    public function edit(): void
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

    public function delete(): void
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
}
