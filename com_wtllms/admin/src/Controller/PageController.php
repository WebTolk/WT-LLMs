<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

/**
 * Page controller.
 *
 * @since  1.0.0
 */
final class PageController extends FormController
{
    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_PAGE';

    /**
     * The view item.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_item = 'page';

    /**
     * The view list.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_list = 'pages';
}
