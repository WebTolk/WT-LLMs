<?php

/**
 * @package     Joomla.Api
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Api\Controller;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Application\CMSWebApplicationInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use JsonException;
use RuntimeException;
use Webtolk\Component\Wtllms\Administrator\Exception\RecordException;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Abstract Api controller.
 *
 * @since  1.0.0
 */
abstract class AbstractApiController extends BaseController
{
    /** @var CMSWebApplicationInterface */
    protected $app;

    /**
     * Return only translated record errors. Joomla handles ACL and unexpected exceptions.
     *
     * @since  __DEPLOY_VERSION__
     */
    public function execute($task)
    {
        try {
            return parent::execute($task);
        } catch (RecordException $exception) {
            $this->failJson($exception->getMessage(), $exception->getCode());
        }
    }

    /**
     * Assert Access.
     *
     * @param   string  $action            The action.
     * @param   string  $message           The log message.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function assertAccess(string $action, string $message = 'JERROR_ALERTNOAUTHOR'): void
    {
        if (!$this->app->getIdentity()->authorise($action, 'com_wtllms')) {
            throw new NotAllowed(Text::_($message), 403);
        }
    }

    /**
     * Get the administrator model.
     *
     * @template T of BaseDatabaseModel
     *
     * @param   string           $name           The resource name.
     * @param   class-string<T>  $expectedClass  The expected class.
     * @param   array            $config         The configuration options.
     *
     * @return  T  The resulting model.
     *
     * @since   1.0.0
     */
    protected function getAdministratorModel(string $name, string $expectedClass, array $config = ['ignore_request' => true]): object
    {
        $model = $this->createModel($name, 'Administrator', $config);

        if (!$model instanceof BaseDatabaseModel || !$model instanceof $expectedClass) {
            throw new RuntimeException(Text::_('JLIB_APPLICATION_ERROR_MODEL_CREATE'), 500);
        }

        return $model;
    }

    /**
     * Get the json input.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    protected function getJsonInput(): array
    {
        $raw = $this->input->json->getRaw();

        if (!is_string($raw) || trim($raw) === '') {
            $this->failJson(Text::_('COM_WTLLMS_ERROR_REST_JSON_BODY_REQUIRED'), 400);
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new RecordException(Text::_('COM_WTLLMS_ERROR_REST_INVALID_JSON_BODY'), 400);
        }

        if (!is_array($decoded) || !str_starts_with(ltrim($raw), '{')) {
            $this->failJson(Text::_('COM_WTLLMS_ERROR_REST_JSON_OBJECT_REQUIRED'), 400);
        }

        if ($decoded === []) {
            $this->failJson(Text::_('COM_WTLLMS_ERROR_REST_JSON_FIELDS_REQUIRED'), 400);
        }

        return $decoded;
    }

    /**
     * Require Id.
     *
     * @return  integer  The resulting identifier.
     *
     * @since   1.0.0
     */
    protected function requireId(): int
    {
        $id = $this->input->getInt('id');

        if ($id <= 0) {
            $this->failJson(Text::_('COM_WTLLMS_ERROR_REST_ID_REQUIRED'), 400);
        }

        return $id;
    }

    /**
     * Send Json.
     *
     * @param   array    $data              The submitted data.
     * @param   integer  $status            The status.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function sendJson(array $data, int $status = 200): void
    {
        $body = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if (!is_string($body)) {
            throw new RuntimeException(Text::_('JERROR_AN_ERROR_HAS_OCCURRED'), 500);
        }

        $this->app->setHeader('status', (string) $status, true);
        $this->app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $this->app->sendHeaders();
        echo $body;
        $this->app->close();
    }

    /**
     * Fail Json.
     *
     * @param   string   $message           The log message.
     * @param   integer  $status            The status.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function failJson(string $message, int $status = 400): void
    {
        $this->sendJson(['error' => $message], $status);
    }
}
