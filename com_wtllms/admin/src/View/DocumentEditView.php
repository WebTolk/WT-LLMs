<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Registry\Registry;
use Webtolk\Component\Wtllms\Administrator\Model\DocumentModel;

abstract class DocumentEditView extends BaseHtmlView
{
    public object $item;

    public Form $form;

    public Registry $state;

    public array $llmsTxtFileStatus = [];

    public array $llmsFullTxtFileStatus = [];

    public array $mainFieldsets = [];

    public array $sideFieldsets = ['details', 'generation'];

    public string $activeView = 'llmstxt';

    public bool $isStubView = false;

    public string $stubTitleKey = '';

    public string $stubDescriptionKey = '';

    protected string $toolbarTitleKey = 'COM_WTLLMS_MANAGER_LLMS_TXT_EDIT';

    protected string $toolbarIcon = 'file-alt';

    protected string $previewFile = 'llms.txt';

    protected bool $allowApply = true;

    protected bool $allowPreview = true;

    protected bool $allowVersions = true;

    public function display($tpl = null): void
    {
        /** @var DocumentModel $model */
        $model = $this->getModel('Document');

        $this->state = $model->getState();
        $this->item = $model->getItem();
        $this->form = $model->getForm();
        $this->llmsTxtFileStatus = $model->getLlmsTxtFileStatus($this->item);
        $this->llmsFullTxtFileStatus = $model->getLlmsFullTxtFileStatus($this->item);

        $this->addToolbar();
        $this->getDocument()->getWebAssetManager()->useScript('form.validate');
        $this->getDocument()->getWebAssetManager()->addInlineStyle(
            '#toolbar-Очистить-кэш, joomla-toolbar-button:has([onclick*="RegularLabs.CacheCleaner"]) { display: none !important; }'
        );

        parent::display($tpl);
    }

    private function addToolbar(): void
    {
        $canDo = ContentHelper::getActions('com_wtllms');

        ToolbarHelper::title(Text::_($this->toolbarTitleKey), $this->toolbarIcon);

        if ($canDo->get('core.edit') && $this->allowApply) {
            ToolbarHelper::apply('document.apply');
        }

        if ($this->allowPreview) {
            $this->getDocument()->getToolbar()
                ->linkButton('preview', 'COM_WTLLMS_TOOLBAR_PREVIEW')
                ->url(Uri::root() . $this->previewFile)
                ->target('_blank')
                ->attributes(['rel' => 'noopener noreferrer']);
        }

        if (
            $this->allowVersions
            && !empty($this->item->id)
            && ComponentHelper::isEnabled('com_contenthistory')
            && $this->state->get('params')->get('save_history', 0)
            && $canDo->get('core.edit')
        ) {
            $this->getDocument()->getToolbar()->versions('com_wtllms.document', $this->item->id);
        }
    }
}
