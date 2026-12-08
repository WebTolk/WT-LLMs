<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Llmstxt controller.
 *
 * @since  1.0.0
 */
final class LlmstxtController extends FormController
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

    /**
     * Get the redirect to item append.
     *
     * @param   mixed  $recordId          The record id.
     * @param   mixed  $urlVar            The url var.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    protected function getRedirectToItemAppend($recordId = null, $urlVar = 'id'): string
    {
        return '&view=llmstxt&id=1';
    }

    /**
     * Get the redirect to list append.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    protected function getRedirectToListAppend(): string
    {
        return '&view=llmstxt&id=1';
    }

    /**
     * Cancel editing and redirect to the component.
     *
     * @param   mixed  $key               The key.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    public function cancel($key = null): bool
    {
        $result = parent::cancel($key);
        $this->setRedirect(Route::_('index.php?option=com_wtllms&view=llmstxt&id=1', false));

        return $result;
    }
}
