<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

use Joomla\CMS\Application\CMSWebApplicationInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Menu\MenuItem;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Public Url service.
 *
 * @since  1.0.0
 */
final class PublicUrlService
{
    /**
     * Build the generated files urls.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function buildGeneratedFilesUrls(): array
    {
        return [
            'llms_txt'  => $this->buildRootFileUrl('llms.txt'),
            'llms_json' => $this->buildRootFileUrl('llms.json'),
        ];
    }

    /**
     * Build the root file url.
     *
     * @param   string  $filename          The file name.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function buildRootFileUrl(string $filename): string
    {
        return rtrim(Uri::root(), '/') . '/' . ltrim($filename, '/');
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
        if ($itemId <= 0) {
            return '';
        }

        $app = Factory::getApplication();

        if (!$app instanceof CMSWebApplicationInterface) {
            return '';
        }

        $item = $app->getMenu('site')->getItem($itemId);

        if (!$item instanceof MenuItem) {
            return '';
        }

        $link     = 'index.php?Itemid=' . $item->id;
        $language = trim((string) ($item->language ?? ''));

        if ($language !== '' && $language !== '*') {
            $link .= '&lang=' . urlencode($language);
        }

        return Route::link('site', $link, false, Route::TLS_IGNORE, true);
    }

    /**
     * Normalize the site url.
     *
     * @param   string  $url               The URL to process.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    public function normalizeSiteUrl(string $url): string
    {
        $url = trim($url);

        if ($url === '' || $url === '#') {
            return $url;
        }

        if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $url) === 1 || str_starts_with($url, '//')) {
            return $url;
        }

        if (str_starts_with($url, 'index.php') || str_starts_with($url, '&')) {
            return Route::link('site', $url, false, Route::TLS_IGNORE, true);
        }

        return $this->buildRootFileUrl($url);
    }
}
