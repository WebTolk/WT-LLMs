<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

final class IntentController extends FormController
{
    protected $text_prefix = 'COM_WTLLMS_INTENT';

    protected $view_item = 'intent';

    protected $view_list = 'intents';
}
