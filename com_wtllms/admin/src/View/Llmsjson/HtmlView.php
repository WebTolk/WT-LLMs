<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View\Llmsjson;

defined('_JEXEC') or die;

use Webtolk\Component\Wtllms\Administrator\View\DocumentEditView;

final class HtmlView extends DocumentEditView
{
    public array $mainFieldsets = [];

    public string $activeView = 'llmsjson';

    protected string $toolbarTitleKey = 'COM_WTLLMS_MANAGER_LLMS_JSON_EDIT';

    protected string $previewFile = 'llms.json';
}
