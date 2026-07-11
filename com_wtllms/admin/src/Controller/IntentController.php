<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

/**
 * Intent controller.
 *
 * @since  1.0.0
 */
final class IntentController extends FormController
{
    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_INTENT';

    /**
     * The view item.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_item = 'intent';

    /**
     * The view list.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_list = 'intents';
}
