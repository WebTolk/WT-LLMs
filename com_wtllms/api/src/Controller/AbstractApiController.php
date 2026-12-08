<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Api\Controller;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use JsonException;
use RuntimeException;
use Throwable;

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
            throw new NotAllowed($message, 403);
        }
    }

    /**
     * Get the administrator model.
     *
     * @param   string  $name              The resource name.
     * @param   string  $expectedClass     The expected class.
     * @param   array   $config            The configuration options.
     *
     * @return  object  The resulting object.
     *
     * @since   1.0.0
     */
    protected function getAdministratorModel(string $name, string $expectedClass, array $config = ['ignore_request' => true]): object
    {
        $model = $this->app->bootComponent('com_wtllms')->getMVCFactory()->createModel($name, 'Administrator', $config);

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
            $this->failJson(Text::_('COM_WTLLMS_ERROR_REST_INVALID_JSON_BODY'), 400);
        }

        if (!is_array($decoded) || array_is_list($decoded)) {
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

    /**
     * Get the model error.
     *
     * @param   object  $model             The model.
     * @param   string  $fallback          The fallback.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    protected function getModelError(object $model, string $fallback = 'JERROR_AN_ERROR_HAS_OCCURRED'): string
    {
        if (method_exists($model, 'getError')) {
            $error = $model->getError();

            if ($error instanceof Throwable) {
                return $error->getMessage();
            }

            if (is_array($error)) {
                $error = reset($error);
            }

            if (is_scalar($error) && trim((string) $error) !== '') {
                return (string) $error;
            }
        }

        return Text::_($fallback);
    }
}
