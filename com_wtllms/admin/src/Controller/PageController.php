<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

final class PageController extends FormController
{
    protected $text_prefix = 'COM_WTLLMS_PAGE';

    protected $view_item = 'page';

    protected $view_list = 'pages';
}
