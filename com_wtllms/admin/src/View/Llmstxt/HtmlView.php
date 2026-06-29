<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Llmstxt;

defined('_JEXEC') or die;

use Webtolk\Component\Wtllms\Administrator\View\DocumentEditView;

final class HtmlView extends DocumentEditView
{
    public array $mainFieldsets = ['llms_txt'];

    public string $activeView = 'llmstxt';

    protected string $toolbarTitleKey = 'COM_WTLLMS_MANAGER_LLMS_TXT_EDIT';

    protected string $previewFile = 'llms.txt';
}
