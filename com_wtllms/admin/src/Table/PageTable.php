<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Table;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\DispatcherInterface;
use Webtolk\Component\Wtllms\Administrator\Exception\RecordException;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Page table.
 *
 * @since  1.0.0
 */
final class PageTable extends Table
{
    /**
     * Initialise the object.
     *
     * @param   DatabaseInterface     $db                The database driver.
     * @param   ?DispatcherInterface  $dispatcher        The event dispatcher.
     *
     * @since   1.0.0
     */
    public function __construct(DatabaseInterface $db, ?DispatcherInterface $dispatcher = null)
    {
        $this->_supportNullValue = true;

        parent::__construct('#__wtllms_pages', 'id', $db, $dispatcher);
    }

    /**
     * Validate the table data.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    public function check(): bool
    {
        if (trim((string) ($this->title ?? '')) === '') {
            throw new RecordException(Text::_('COM_WTLLMS_ERROR_PAGE_TITLE_REQUIRED'), 400);
        }

        if ((int) ($this->use_menu_item ?? 0) === 1 && (int) ($this->menu_item_id ?? 0) <= 0) {
            throw new RecordException(Text::_('COM_WTLLMS_ERROR_PAGE_URL_REQUIRED'), 400);
        }

        if ((int) ($this->use_menu_item ?? 0) === 0 && trim((string) $this->url) === '') {
            throw new RecordException(Text::_('COM_WTLLMS_ERROR_PAGE_URL_REQUIRED'), 400);
        }

        if (trim((string) $this->page_key) === '') {
            $this->page_key = ApplicationHelper::stringURLSafe((string) $this->title);
        }

        return true;
    }
}
