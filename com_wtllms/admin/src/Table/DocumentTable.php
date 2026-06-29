<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Versioning\VersionableTableInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\DispatcherInterface;

final class DocumentTable extends Table implements VersionableTableInterface
{
    protected $_supportNullValue = true;

    public $typeAlias = 'com_wtllms.document';

    public function __construct(DatabaseInterface $db, ?DispatcherInterface $dispatcher = null)
    {
        parent::__construct('#__wtllms_documents', 'id', $db, $dispatcher);
    }

    public function check(): bool
    {
        try {
            parent::check();
        } catch (\Exception $exception) {
            $this->setError($exception->getMessage());

            return false;
        }

        if (trim((string) $this->title) === '') {
            $this->setError(Text::_('COM_WTLLMS_ERROR_TITLE_REQUIRED'));

            return false;
        }

        if (empty($this->alias)) {
            $this->alias = $this->title;
        }

        $this->alias = ApplicationHelper::stringURLSafe((string) $this->alias, (string) $this->language);

        if (trim(str_replace('-', '', (string) $this->alias)) === '') {
            $this->alias = Factory::getDate()->format('Y-m-d-H-i-s');
        }

        return true;
    }

    public function getTypeAlias(): string
    {
        return $this->typeAlias;
    }
}
