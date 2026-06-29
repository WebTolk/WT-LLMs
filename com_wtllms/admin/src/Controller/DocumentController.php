<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;
use Webtolk\Component\Wtllms\Administrator\Model\DocumentModel;

final class DocumentController extends FormController
{
    protected $text_prefix = 'COM_WTLLMS_DOCUMENT';

    protected $view_item = 'document';

    protected $view_list = 'document';

    public function apply($key = null, $urlVar = 'id'): void
    {
        if ($this->guardLlmsFullStubView()) {
            return;
        }

        parent::apply($key, $urlVar);
    }

    public function save($key = null, $urlVar = 'id'): void
    {
        if ($this->guardLlmsFullStubView()) {
            return;
        }

        parent::save($key, $urlVar);
    }

    public function generate(): void
    {
        if ($this->guardLlmsFullStubView()) {
            return;
        }

        $this->checkToken();

        if (!$this->app->getIdentity()->authorise('core.edit', 'com_wtllms')) {
            throw new NotAllowed('JLIB_APPLICATION_ERROR_EDIT_NOT_PERMITTED', 403);
        }

        if (!$this->app->getIdentity()->authorise('wtllms.generate', 'com_wtllms')) {
            throw new NotAllowed('JERROR_ALERTNOAUTHOR', 403);
        }

        /** @var DocumentModel $model */
        $model = $this->getModel();
        $data = $this->app->getInput()->post->get('jform', [], 'array');

        if (!$model->save($data)) {
            $this->setMessage((string) $model->getError(), 'error');
            $this->setRedirect($this->getEditUrl((int) ($data['id'] ?? 1)));

            return;
        }

        $id = (int) $model->getState($model->getName() . '.id', $data['id'] ?? 1);

        try {
            $result = $model->generateFiles($id);
            $this->setMessage(Text::sprintf('COM_WTLLMS_GENERATE_SUCCESS', $result['llms_txt'], $result['llms_full_txt'], $result['llms_json']));
        } catch (\Throwable $exception) {
            $this->setMessage($exception->getMessage(), 'error');
        }

        $this->setRedirect($this->getEditUrl($id));
    }

    protected function getRedirectUrlToItem($recordId = null, $urlVar = 'id'): string
    {
        return $this->getEditUrl((int) ($recordId ?: 1), $urlVar);
    }

    protected function getRedirectUrlToList(): string
    {
        return $this->getEditUrl(1);
    }

    private function getEditUrl(int $id, string $urlVar = 'id'): string
    {
        $view = $this->getActiveView();
        $append = parent::getRedirectToItemAppend($id, $urlVar);

        return Route::_('index.php?option=com_wtllms&view=' . $view . $append, false);
    }

    private function guardLlmsFullStubView(): bool
    {
        if ($this->getActiveView() !== 'llmsfull') {
            return false;
        }

        $this->setMessage(Text::_('COM_WTLLMS_LLMS_FULL_STUB_CONTROLLER_NOTICE'), 'warning');
        $this->setRedirect($this->getEditUrl(1));

        return true;
    }

    private function getActiveView(): string
    {
        $view = $this->app->getInput()->getCmd('view', 'llmstxt');

        return in_array($view, ['llmstxt', 'llmsfull', 'llmsjson'], true) ? $view : 'llmstxt';
    }
}
