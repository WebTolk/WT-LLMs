<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Table\Menu;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Filesystem\Folder;

class Com_WtllmsInstallerScript
{
    public function postflight(string $type): void
    {
        $this->ensureComponentParams();
        $this->ensureDocumentSchema();
        $this->ensureProfileSchema();
        $this->ensurePagesLinkSchema();
        $this->ensureContentType();
        $this->ensureAdminMenuLinks();

        if (strtolower($type) === 'install') {
            $this->ensureWebservicesPluginEnabled();
        }

        $this->removeObsoleteApiModels();
    }

    private function ensureWebservicesPluginEnabled(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $element = 'wtllms';
        $folder = 'webservices';

        $query = $db->getQuery(true)
            ->update($db->quoteName('#__extensions'))
            ->set($db->quoteName('enabled') . ' = 1')
            ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
            ->where($db->quoteName('element') . ' = :element')
            ->where($db->quoteName('folder') . ' = :folder')
            ->bind(':element', $element)
            ->bind(':folder', $folder);

        $db->setQuery($query)->execute();
    }

    private function removeObsoleteApiModels(): void
    {
        $path = JPATH_ROOT . '/api/components/com_wtllms/src/Model';

        if (is_dir($path)) {
            Folder::delete($path);
        }
    }

    public function uninstall(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $typeAlias = 'com_wtllms.document';

        $query = $db->getQuery(true)
            ->delete($db->quoteName('#__content_types'))
            ->where($db->quoteName('type_alias') . ' = :type_alias')
            ->bind(':type_alias', $typeAlias);

        $db->setQuery($query)->execute();
    }

    private function ensureComponentParams(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $element = 'com_wtllms';
        $params = json_encode(['save_history' => '1', 'history_limit' => '10'], JSON_THROW_ON_ERROR);

        $query = $db->getQuery(true)
            ->update($db->quoteName('#__extensions'))
            ->set($db->quoteName('params') . ' = :params')
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'))
            ->where($db->quoteName('element') . ' = :element')
            ->where('(' . $db->quoteName('params') . ' = ' . $db->quote('') . ' OR ' . $db->quoteName('params') . ' = ' . $db->quote('{}') . ')')
            ->bind(':params', $params)
            ->bind(':element', $element);

        $db->setQuery($query)->execute();
    }

    private function ensureContentType(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $typeAlias = 'com_wtllms.document';

        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__content_types'))
            ->where($db->quoteName('type_alias') . ' = :type_alias')
            ->bind(':type_alias', $typeAlias);

        $exists = (int) $db->setQuery($query)->loadResult();

        $table = [
            'special' => [
                'dbtable' => '#__wtllms_documents',
                'key' => 'id',
                'type' => 'DocumentTable',
                'prefix' => 'Webtolk\\Component\\Wtllms\\Administrator\\Table\\',
                'config' => 'array()',
            ],
        ];
        $fieldMappings = [
            'common' => [
                'core_content_item_id' => 'id',
                'core_title' => 'title',
                'core_state' => 'state',
                'core_alias' => 'alias',
                'core_created_time' => 'created',
                'core_created_user_id' => 'created_by',
                'core_modified_time' => 'modified',
                'core_body' => 'llms_txt',
                'core_language' => 'language',
                'core_ordering' => 'ordering',
                'asset_id' => 'asset_id',
                'note' => 'note',
            ],
            'special' => [
                'llms_full_txt' => 'llms_full_txt',
                'last_generated_at' => 'last_generated_at',
            ],
        ];
        $historyOptions = [
            'formFile' => 'administrator/components/com_wtllms/forms/document.xml',
            'hideFields' => ['asset_id', 'checked_out', 'checked_out_time'],
            'ignoreChanges' => ['modified_by', 'modified', 'checked_out', 'checked_out_time', 'last_generated_at'],
            'convertToInt' => ['state', 'ordering'],
            'displayLookup' => [
                [
                    'sourceColumn' => 'created_by',
                    'targetTable' => '#__users',
                    'targetColumn' => 'id',
                    'displayColumn' => 'name',
                ],
                [
                    'sourceColumn' => 'modified_by',
                    'targetTable' => '#__users',
                    'targetColumn' => 'id',
                    'displayColumn' => 'name',
                ],
            ],
        ];

        $columns = ['type_title', 'type_alias', 'table', 'rules', 'field_mappings', 'router', 'content_history_options'];
        $values = [
            $db->quote('COM_WTLLMS_CONTENT_TYPE_DOCUMENT'),
            $db->quote($typeAlias),
            $db->quote(json_encode($table, JSON_THROW_ON_ERROR)),
            $db->quote(''),
            $db->quote(json_encode($fieldMappings, JSON_THROW_ON_ERROR)),
            $db->quote(''),
            $db->quote(json_encode($historyOptions, JSON_THROW_ON_ERROR)),
        ];

        if ($exists > 0) {
            $query = $db->getQuery(true)
                ->update($db->quoteName('#__content_types'))
                ->set($db->quoteName('type_title') . ' = ' . $values[0])
                ->set($db->quoteName('table') . ' = ' . $values[2])
                ->set($db->quoteName('field_mappings') . ' = ' . $values[4])
                ->set($db->quoteName('content_history_options') . ' = ' . $values[6])
                ->where($db->quoteName('type_alias') . ' = :type_alias')
                ->bind(':type_alias', $typeAlias);

            $db->setQuery($query)->execute();

            return;
        }

        $query = $db->getQuery(true)
            ->insert($db->quoteName('#__content_types'))
            ->columns($db->quoteName($columns))
            ->values(implode(',', $values));

        $db->setQuery($query)->execute();
    }

    private function ensureDocumentSchema(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $columns = $db->getTableColumns('#__wtllms_documents', false);

        if (isset($columns['llms_full_txt'])) {
            return;
        }

        $query = 'ALTER TABLE ' . $db->quoteName('#__wtllms_documents')
            . ' ADD COLUMN ' . $db->quoteName('llms_full_txt') . ' mediumtext AFTER ' . $db->quoteName('llms_txt');

        $db->setQuery($query)->execute();
    }

    private function ensureProfileSchema(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $columns = $db->getTableColumns('#__wtllms_profiles', false);

        if (!isset($columns['contacts_use_menu_item'])) {
            $query = 'ALTER TABLE ' . $db->quoteName('#__wtllms_profiles')
                . ' ADD COLUMN ' . $db->quoteName('contacts_use_menu_item') . ' tinyint NOT NULL DEFAULT 0 AFTER ' . $db->quoteName('is_location_bound');

            $db->setQuery($query)->execute();
        }

        $columns = $db->getTableColumns('#__wtllms_profiles', false);

        if (!isset($columns['contacts_menu_item'])) {
            $query = 'ALTER TABLE ' . $db->quoteName('#__wtllms_profiles')
                . ' ADD COLUMN ' . $db->quoteName('contacts_menu_item') . ' int unsigned NOT NULL DEFAULT 0 AFTER ' . $db->quoteName('contacts_use_menu_item');

            $db->setQuery($query)->execute();
        }
    }

    private function ensurePagesLinkSchema(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $columns = $db->getTableColumns('#__wtllms_pages', false);

        if (!isset($columns['use_menu_item'])) {
            $query = 'ALTER TABLE ' . $db->quoteName('#__wtllms_pages')
                . ' ADD COLUMN ' . $db->quoteName('use_menu_item') . ' tinyint NOT NULL DEFAULT 1 AFTER ' . $db->quoteName('title');

            $db->setQuery($query)->execute();
        }

        $columns = $db->getTableColumns('#__wtllms_pages', false);

        if (!isset($columns['menu_item_id'])) {
            $query = 'ALTER TABLE ' . $db->quoteName('#__wtllms_pages')
                . ' ADD COLUMN ' . $db->quoteName('menu_item_id') . ' int unsigned NOT NULL DEFAULT 0 AFTER ' . $db->quoteName('use_menu_item');

            $db->setQuery($query)->execute();
        }
    }

    private function ensureAdminMenuLinks(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $links = [
            'COM_WTLLMS' => 'index.php?option=com_wtllms&view=main',
            'COM_WTLLMS_MENU_MAIN' => 'index.php?option=com_wtllms&view=main',
            'COM_WTLLMS_MENU_LLMS_TXT' => 'index.php?option=com_wtllms&view=llmstxt',
            'COM_WTLLMS_MENU_LLMS_FULL_TXT' => 'index.php?option=com_wtllms&view=llmsfull',
            'COM_WTLLMS_MENU_LLMS_JSON' => 'index.php?option=com_wtllms&view=llmsjson',
            'COM_WTLLMS_MENU_LLMS_JSON_PROFILE' => 'index.php?option=com_wtllms&view=profile',
            'COM_WTLLMS_MENU_LLMS_JSON_IMPORT' => 'index.php?option=com_wtllms&view=import',
            'COM_WTLLMS_MENU_LLMS_JSON_INTENTS' => 'index.php?option=com_wtllms&view=intents',
            'COM_WTLLMS_MENU_LLMS_JSON_PAGES' => 'index.php?option=com_wtllms&view=pages',
        ];

        foreach ($links as $title => $link) {
            $query = $db->getQuery(true)
                ->update($db->quoteName('#__menu'))
                ->set($db->quoteName('link') . ' = :link')
                ->where($db->quoteName('client_id') . ' = 1')
                ->where($db->quoteName('title') . ' = :title')
                ->bind(':link', $link)
                ->bind(':title', $title);

            $db->setQuery($query)->execute();
        }

        $this->nestLlmsJsonAdminMenuItems();
    }

    private function nestLlmsJsonAdminMenuItems(): void
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $componentId = $this->getComponentId();

        if ($componentId === 0) {
            return;
        }

        $jsonItem = $this->getAdminMenuItem('COM_WTLLMS_MENU_LLMS_JSON', $componentId);

        if ($jsonItem === null) {
            return;
        }

        foreach (['COM_WTLLMS_MENU_LLMS_JSON_IMPORT', 'COM_WTLLMS_MENU_LLMS_JSON_INTENTS', 'COM_WTLLMS_MENU_LLMS_JSON_PAGES'] as $title) {
            $item = $this->getAdminMenuItem($title, $componentId);

            if ($item === null) {
                continue;
            }

            $parentId = (int) $jsonItem->id;
            $level = (int) $jsonItem->level + 1;
            $path = $jsonItem->path . '/' . $item->alias;
            $itemId = (int) $item->id;

            $query = $db->getQuery(true)
                ->update($db->quoteName('#__menu'))
                ->set($db->quoteName('parent_id') . ' = :parent_id')
                ->set($db->quoteName('level') . ' = :level')
                ->set($db->quoteName('path') . ' = :path')
                ->where($db->quoteName('id') . ' = :id')
                ->bind(':parent_id', $parentId, ParameterType::INTEGER)
                ->bind(':level', $level, ParameterType::INTEGER)
                ->bind(':path', $path)
                ->bind(':id', $itemId, ParameterType::INTEGER);

            $db->setQuery($query)->execute();
        }

        $menu = new Menu($db);
        $menu->rebuild();
    }

    private function getComponentId(): int
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);

        $query = $db->getQuery(true)
            ->select($db->quoteName('extension_id'))
            ->from($db->quoteName('#__extensions'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'))
            ->where($db->quoteName('element') . ' = ' . $db->quote('com_wtllms'));

        return (int) $db->setQuery($query)->loadResult();
    }

    private function getAdminMenuItem(string $title, int $componentId): ?object
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);

        $query = $db->getQuery(true)
            ->select($db->quoteName(['id', 'alias', 'path', 'level']))
            ->from($db->quoteName('#__menu'))
            ->where($db->quoteName('client_id') . ' = 1')
            ->where($db->quoteName('component_id') . ' = :component_id')
            ->where($db->quoteName('title') . ' = :title')
            ->bind(':component_id', $componentId, ParameterType::INTEGER)
            ->bind(':title', $title);

        $item = $db->setQuery($query)->loadObject();

        return $item instanceof \stdClass ? $item : null;
    }
}
