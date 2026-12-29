<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\View;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
use UnexpectedValueException;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Common title and toolbar for WT LLMs administrator views.
 *
 * @since  __DEPLOY_VERSION__
 */
abstract class AdministratorHtmlView extends HtmlView
{
    protected function createToolbar(string $title, string $icon): Toolbar
    {
        $document = $this->getDocument();

        if (!$document instanceof HtmlDocument) {
            throw new UnexpectedValueException(Text::_('JERROR_AN_ERROR_HAS_OCCURRED'));
        }

        ToolbarHelper::title(Text::_($title), $icon);
        $toolbar = $document->getToolbar();

        if ($this->getCurrentUser()->authorise('core.admin', 'com_wtllms')) {
            $toolbar->preferences('com_wtllms');
        }

        return $toolbar;
    }
}
