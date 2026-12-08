<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Api\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Webtolk\Component\Wtllms\Administrator\Model\ImportModel;
use Webtolk\Component\Wtllms\Administrator\Model\IntentModel;
use Webtolk\Component\Wtllms\Administrator\Model\IntentsModel;
use Webtolk\Component\Wtllms\Administrator\Model\LlmstxtModel;
use Webtolk\Component\Wtllms\Administrator\Model\PageModel;
use Webtolk\Component\Wtllms\Administrator\Model\PagesModel;
use Webtolk\Component\Wtllms\Administrator\Model\ProfileModel;
use Webtolk\Component\Wtllms\Administrator\Service\GenerationService;
use Webtolk\Component\Wtllms\Administrator\Service\SchemaDescriptorService;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Wtllms controller.
 *
 * @since  1.0.0
 */
final class WtllmsController extends AbstractApiController
{
    /**
     * The component manage action.
     *
     * @var    string
     * @since  1.0.0
     */
    private const ACTION_MANAGE = 'core.manage';

    /**
     * The component generate action.
     *
     * @var    string
     * @since  1.0.0
     */
    private const ACTION_GENERATE = 'wtllms.generate';

    /**
     * The default view.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $default_view = 'wtllms';

    /**
     * Display Profile.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayProfile($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var ProfileModel $model */
        $model = $this->getAdministratorModel('Profile', ProfileModel::class);
        $this->sendJson(['data' => $model->getApiData()]);

        return $this;
    }

    /**
     * Edit Profile.
     *
     * @return  void
     *
     * @since   1.0.0
     */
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

    /**
     * Display Llmstxt.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayLlmstxt($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var LlmstxtModel $model */
        $model = $this->getAdministratorModel('Llmstxt', LlmstxtModel::class);
        $item  = $model->getApiData();

        if ($item === false) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['data' => $item]);

        return $this;
    }

    /**
     * Edit Llmstxt.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function editLlmstxt(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var LlmstxtModel $model */
        $model = $this->getAdministratorModel('Llmstxt', LlmstxtModel::class);
        $item  = $model->saveApi($this->getJsonInput());

        if ($item === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_LLMSTXT_NOT_FOUND') ? 404 : 400;
            $this->failJson($this->getModelError($model), $status);
        }

        $this->sendJson(['data' => $item]);
    }

    /**
     * Display Import.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayImport($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var ImportModel $model */
        $model = $this->getAdministratorModel('Import', ImportModel::class);
        $this->sendJson(['data' => $model->getApiData()]);

        return $this;
    }

    /**
     * Edit Import.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function editImport(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var ImportModel $model */
        $model = $this->getAdministratorModel('Import', ImportModel::class);
        $item  = $model->saveApi($this->getJsonInput());

        if ($item === false) {
            $this->failJson($this->getModelError($model), 400);
        }

        $this->sendJson(['data' => $item]);
    }

    /**
     * Display Intents.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayIntents($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var IntentsModel $model */
        $model = $this->getAdministratorModel('Intents', IntentsModel::class);
        $this->sendJson(['data' => $model->getApiItems()]);

        return $this;
    }

    /**
     * Display Intent.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayIntent($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var IntentModel $model */
        $model = $this->getAdministratorModel('Intent', IntentModel::class);
        $item  = $model->getApiData($this->requireId());

        if ($item === false) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['data' => $item]);

        return $this;
    }

    /**
     * Add Intent.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function addIntent(): void
    {
        $this->assertAccess('core.create', 'JLIB_APPLICATION_ERROR_CREATE_RECORD_NOT_PERMITTED');

        /** @var IntentModel $model */
        $model   = $this->getAdministratorModel('Intent', IntentModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), 0);

        if ($savedId === false) {
            $this->failJson($this->getModelError($model), 400);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item], 201);
    }

    /**
     * Edit Intent.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function editIntent(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var IntentModel $model */
        $model   = $this->getAdministratorModel('Intent', IntentModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), $this->requireId());

        if ($savedId === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_INTENT_NOT_FOUND') ? 404 : 400;
            $this->failJson($this->getModelError($model), $status);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item]);
    }

    /**
     * Delete the intent.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function deleteIntent(): void
    {
        $this->assertAccess('core.delete', 'JLIB_APPLICATION_ERROR_DELETE_NOT_PERMITTED');

        /** @var IntentModel $model */
        $model = $this->getAdministratorModel('Intent', IntentModel::class);
        $id    = $this->requireId();

        if (!$model->deleteApi($id)) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['success' => true, 'data' => ['id' => $id]]);
    }

    /**
     * Display Pages.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayPages($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var PagesModel $model */
        $model = $this->getAdministratorModel('Pages', PagesModel::class);
        $this->sendJson(['data' => $model->getApiItems()]);

        return $this;
    }

    /**
     * Display Page.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displayPage($cachable = false, $urlparams = []): static
    {
        $this->assertAccess(self::ACTION_MANAGE);

        /** @var PageModel $model */
        $model = $this->getAdministratorModel('Page', PageModel::class);
        $item  = $model->getApiData($this->requireId());

        if ($item === false) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['data' => $item]);

        return $this;
    }

    /**
     * Add Page.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function addPage(): void
    {
        $this->assertAccess('core.create', 'JLIB_APPLICATION_ERROR_CREATE_RECORD_NOT_PERMITTED');

        /** @var PageModel $model */
        $model   = $this->getAdministratorModel('Page', PageModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), 0);

        if ($savedId === false) {
            $this->failJson($this->getModelError($model), 400);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item], 201);
    }

    /**
     * Edit Page.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function editPage(): void
    {
        $this->assertAccess('core.edit', 'JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED');

        /** @var PageModel $model */
        $model   = $this->getAdministratorModel('Page', PageModel::class);
        $savedId = $model->saveApi($this->getJsonInput(), $this->requireId());

        if ($savedId === false) {
            $status = $this->getModelError($model) === Text::_('COM_WTLLMS_ERROR_PAGE_NOT_FOUND') ? 404 : 400;
            $this->failJson($this->getModelError($model), $status);
        }

        $item = $model->getApiData((int) $savedId);

        $this->sendJson(['data' => $item]);
    }

    /**
     * Delete the page.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function deletePage(): void
    {
        $this->assertAccess('core.delete', 'JLIB_APPLICATION_ERROR_DELETE_NOT_PERMITTED');

        /** @var PageModel $model */
        $model = $this->getAdministratorModel('Page', PageModel::class);
        $id    = $this->requireId();

        if (!$model->deleteApi($id)) {
            $this->failJson($this->getModelError($model), 404);
        }

        $this->sendJson(['success' => true, 'data' => ['id' => $id]]);
    }

    /**
     * Generate root AI files.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function generateFiles(): void
    {
        $this->assertAccess(self::ACTION_GENERATE);

        $service    = new GenerationService(Factory::getContainer()->get(DatabaseInterface::class));
        $publicUrls = $service->generate(1);

        /** @var LlmstxtModel $model */
        $model = $this->getAdministratorModel('Llmstxt', LlmstxtModel::class);

        $this->sendJson([
            'success' => true,
            'data'    => [
                'urls'    => $publicUrls,
                'llmstxt' => $model->getApiData(),
            ],
        ]);
    }

    /**
     * Display Schema.
     *
     * @param   mixed  $cachable          The cachable.
     * @param   mixed  $urlparams         The urlparams.
     *
     * @return  static  The resulting value.
     *
     * @since   1.0.0
     */
    public function displaySchema($cachable = false, $urlparams = []): static
    {
        $this->sendJson((new SchemaDescriptorService())->getLlmsJsonAgentSchema());

        return $this;
    }
}
