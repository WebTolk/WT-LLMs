<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Builder Support service.
 *
 * @since  1.0.0
 */
final class BuilderSupportService
{
    /**
     * Initialise the object.
     *
     * @param   DatabaseInterface  $db                The database driver.
     * @param   ?PublicUrlService  $publicUrlService  The public url service.
     *
     * @since   1.0.0
     */
    public function __construct(
        private readonly DatabaseInterface $db,
        private ?PublicUrlService $publicUrlService = null
    ) {
    }

    /**
     * Load the profile.
     *
     * @return  object  The resulting object.
     *
     * @since   1.0.0
     */
    public function loadProfile(): object
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName('#__wtllms_profiles'))
            ->where($this->db->quoteName('id') . ' = 1');

        return $this->db->setQuery($query)->loadObject() ?: (object) ['id' => 1];
    }

    /**
     * Build the contacts primary url.
     *
     * @param   object  $profile           The profile record.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function buildContactsPrimaryUrl(object $profile): string
    {
        if ((int) ($profile->contacts_use_menu_item ?? 0) === 1) {
            return $this->buildMenuItemUrl((int) ($profile->contacts_menu_item ?? 0));
        }

        return $this->normalizeLinkUrl((string) ($profile->contacts_primary_url ?? ''));
    }

    /**
     * Build the menu item url.
     *
     * @param   integer  $itemId            The record identifier.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function buildMenuItemUrl(int $itemId): string
    {
        return $this->getPublicUrlService()->buildMenuItemUrl($itemId);
    }

    /**
     * Normalize the link url.
     *
     * @param   string  $url               The URL to process.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function normalizeLinkUrl(string $url): string
    {
        return $this->getPublicUrlService()->normalizeSiteUrl($url);
    }

    /**
     * Render the plain.
     *
     * @param   string  $value             The value to process.
     * @param   string  $context           The operation context.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function renderPlain(string $value, string $context): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        PluginHelper::importPlugin('content');
        $item = (object) ['text' => $value];
        Factory::getApplication()->getDispatcher()->dispatch(
            'onContentPrepare',
            new ContentPrepareEvent('onContentPrepare', ['context' => $context, 'subject' => $item, 'params' => new Registry()])
        );

        return trim(preg_replace('/\s+/u', ' ', strip_tags((string) $item->text)) ?? '');
    }

    /**
     * Split the csv.
     *
     * @param   string   $value             The value to process.
     * @param   bool  $decodeJsonList    The decode json list.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function splitCsv(string $value, bool $decodeJsonList = false): array
    {
        if ($decodeJsonList) {
            $jsonList = $this->decodeStringList($value);

            if ($jsonList !== null) {
                return $jsonList;
            }
        }

        return array_values(array_filter(array_map('trim', explode(',', $value)), static fn ($item) => $item !== ''));
    }

    /**
     * Split the lines.
     *
     * @param   string   $value             The value to process.
     * @param   bool  $decodeJsonList    The decode json list.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function splitLines(string $value, bool $decodeJsonList = false): array
    {
        if ($decodeJsonList) {
            $jsonList = $this->decodeStringList($value);

            if ($jsonList !== null) {
                return $jsonList;
            }
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $value) ?: []), static fn ($item) => $item !== ''));
    }

    /**
     * Split the mixed list.
     *
     * @param   string   $value             The value to process.
     * @param   bool  $decodeJsonList    The decode json list.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function splitMixedList(string $value, bool $decodeJsonList = false): array
    {
        if ($decodeJsonList) {
            $jsonList = $this->decodeStringList($value);

            if ($jsonList !== null) {
                return $jsonList;
            }
        }

        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/u', $value) ?: []), static fn ($item) => $item !== ''));
    }

    /**
     * Normalize the rows.
     *
     * @param   mixed  $rows              The rows to process.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function normalizeRows(mixed $rows): array
    {
        if ($rows instanceof Registry) {
            return $rows->toArray();
        }

        if (is_string($rows)) {
            $decoded = json_decode($rows, true);

            return is_array($decoded) ? array_values($decoded) : [];
        }

        return is_array($rows) ? array_values($rows) : [];
    }

    /**
     * Decode the string list.
     *
     * @param   string  $value             The value to process.
     *
     * @return  ?array  The resulting value.
     *
     * @since   1.0.0
     */
    private function decodeStringList(string $value): ?array
    {
        $value = trim($value);

        if ($value === '' || !str_starts_with($value, '[')) {
            return null;
        }

        $decoded = json_decode($value, true);

        if (!is_array($decoded) || json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return array_values(array_filter(array_map(static fn ($item) => trim((string) $item), $decoded), static fn ($item) => $item !== ''));
    }

    /**
     * Get the public url service.
     *
     * @return  PublicUrlService  The resulting value.
     *
     * @since   1.0.0
     */
    private function getPublicUrlService(): PublicUrlService
    {
        return $this->publicUrlService ??= new PublicUrlService();
    }
}
