<?php

namespace Webtolk\Component\Wtllms\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Versioning\VersionableTableInterface;
use Joomla\Database\DatabaseDriver;
use Joomla\Event\DispatcherInterface;

final class LlmstxtTable extends Table implements VersionableTableInterface
{
    protected $_supportNullValue = true;

    public $typeAlias = 'com_wtllms.llmstxt';

    public function __construct(DatabaseDriver $db, ?DispatcherInterface $dispatcher = null)
    {
        parent::__construct('#__wtllms_llmstxt', 'id', $db, $dispatcher);
    }

    public function check(): bool
    {
        if (trim((string) ($this->title ?? '')) === '') {
            $this->title = Text::_('COM_WTLLMS_MENU_LLMS_TXT');
        }

        return parent::check();
    }

    public function getTypeAlias(): string
    {
        return $this->typeAlias;
    }
}
