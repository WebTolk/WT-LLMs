<?php

namespace Webtolk\Component\Wtllms\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

/**
 * Intents controller.
 *
 * @since  1.0.0
 */
final class IntentsController extends AdminController
{
    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_INTENTS';

    /**
     * Get the model.
     *
     * @param   mixed  $name              The resource name.
     * @param   mixed  $prefix            The prefix.
     * @param   mixed  $config            The configuration options.
     *
     * @return  BaseDatabaseModel|bool  The resulting value.
     *
     * @since   1.0.0
     */
    public function getModel($name = 'Intent', $prefix = 'Administrator', $config = ['ignore_request' => true]): BaseDatabaseModel|bool
    {
        return parent::getModel($name, $prefix, $config);
    }
}
