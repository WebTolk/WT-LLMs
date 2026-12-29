<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Llmstxt controller.
 *
 * @since  1.0.0
 */
final class LlmstxtController extends SingletonController
{
    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_LLMSTXT';
    /**
     * The view item.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_item = 'llmstxt';
    /**
     * The view list.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $view_list = 'llmstxt';
}
