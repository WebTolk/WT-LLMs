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

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Intent table.
 *
 * @since  1.0.0
 */
final class IntentTable extends Table
{
    /**
     * Whether null values are supported.
     *
     * @var    bool
     * @since  1.0.0
     */
    protected $_supportNullValue = true;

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
        parent::__construct('#__wtllms_intents', 'id', $db, $dispatcher);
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
        if (trim((string) $this->title) === '') {
            $this->setError(Text::_('COM_WTLLMS_ERROR_INTENT_TITLE_REQUIRED'));

            return false;
        }

        if (trim((string) $this->intent_key) === '') {
            $this->intent_key = ApplicationHelper::stringURLSafe((string) $this->title);
        }

        return true;
    }
}
