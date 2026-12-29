<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Llmstxt;

use Joomla\CMS\Form\Form;
use Webtolk\Component\Wtllms\Administrator\Model\LlmstxtModel;
use Webtolk\Component\Wtllms\Administrator\View\AdministratorHtmlView;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Html View implementation.
 *
 * @since  1.0.0
 */
final class HtmlView extends AdministratorHtmlView
{
    /**
     * The form instance.
     *
     * @var    ?Form
     * @since  1.0.0
     */
    public ?Form $form = null;

    /**
     * The current item.
     *
     * @var    ?object
     * @since  1.0.0
     */
    public ?object $item = null;

    /**
     * The generated file status.
     *
     * @var    ?array
     * @since  1.0.0
     */
    public ?array $fileStatus = null;

    /**
     * Display the view.
     *
     * @param   mixed  $tpl               The template file to load.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function display($tpl = null): void
    {
        /** @var LlmstxtModel $model */
        $model = $this->getModel('Llmstxt');

        $this->form       = $model->getForm();
        $this->item       = $model->getItem(1);
        $this->fileStatus = $model->getLlmsTxtFileStatus($this->item);

        $this->addToolbar();
        $this->getDocument()->getWebAssetManager()->useScript('keepalive')->useScript('form.validate');

        parent::display($tpl);
    }

    /**
     * Add Toolbar.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function addToolbar(): void
    {
        $toolbar = $this->createToolbar('COM_WTLLMS_MANAGER_LLMS_TXT_EDIT', 'file-alt');

        if ($this->getCurrentUser()->authorise('core.edit', 'com_wtllms')) {
            $toolbar->apply('llmstxt.apply');
            $toolbar->save('llmstxt.save');
        }

        if (!empty($this->item->id)) {
            $toolbar->versions('com_wtllms.llmstxt', $this->item->id);
        }
    }
}
