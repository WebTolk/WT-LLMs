<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Table;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Versioning\VersionableTableInterface;
use Joomla\Database\DatabaseDriver;
use Joomla\Event\DispatcherInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Llmstxt table.
 *
 * @since  1.0.0
 */
final class LlmstxtTable extends Table implements VersionableTableInterface
{
    /**
     * Whether null values are supported.
     *
     * @var    bool
     * @since  1.0.0
     */
    protected $_supportNullValue = true;

    /**
     * The content type alias.
     *
     * @var    string
     * @since  1.0.0
     */
    public $typeAlias = 'com_wtllms.llmstxt';

    /**
     * Initialise the object.
     *
     * @param   DatabaseDriver        $db                The database driver.
     * @param   ?DispatcherInterface  $dispatcher        The event dispatcher.
     *
     * @since   1.0.0
     */
    public function __construct(DatabaseDriver $db, ?DispatcherInterface $dispatcher = null)
    {
        parent::__construct('#__wtllms_llmstxt', 'id', $db, $dispatcher);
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
            $this->title = Text::_('COM_WTLLMS_MENU_LLMS_TXT');
        }

        return parent::check();
    }

    /**
     * Get the type alias.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function getTypeAlias(): string
    {
        return $this->typeAlias;
    }
}
