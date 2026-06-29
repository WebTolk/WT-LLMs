<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Webtolk\Component\Wtllms\Administrator\Model\DocumentModel;

final class DocumentController extends AbstractApiController
{
    protected $default_view = 'document';

    public function display($cachable = false, $urlparams = []): static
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

    public function edit(): void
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

    public function generate(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');
        $this->assertAccess('wtllms.generate');

        /** @var DocumentModel $model */
        $model = $this->getAdministratorModel('Document', DocumentModel::class);
        $result = $model->generateApiDocument();

        if ($result === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_DOCUMENT_NOT_FOUND') ? 404 : 500;
            $this->failJson($this->getModelError($model), $status);
        }

        $this->sendJson(['data' => $result]);
    }
}
