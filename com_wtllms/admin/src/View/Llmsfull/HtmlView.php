<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Llmsfull;

defined('_JEXEC') or die;

use Webtolk\Component\Wtllms\Administrator\View\DocumentEditView;

final class HtmlView extends DocumentEditView
{
    public array $mainFieldsets = [];

    public array $sideFieldsets = [];

    public string $activeView = 'llmsfull';

    public bool $isStubView = true;

    public string $stubTitleKey = 'COM_WTLLMS_LLMS_FULL_STUB_TITLE';

    public string $stubDescriptionKey = 'COM_WTLLMS_LLMS_FULL_STUB_DESC';

    protected string $toolbarTitleKey = 'COM_WTLLMS_MANAGER_LLMS_FULL_TXT_EDIT';

    protected string $previewFile = 'llms-full.txt';

    protected bool $allowApply = false;

    protected bool $allowVersions = false;
}
