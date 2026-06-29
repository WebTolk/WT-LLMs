<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Menu\MenuItem;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

final class PublicUrlService
{
    public function buildGeneratedFilesUrls(): array
    {
        return [
            'llms_txt' => $this->buildRootFileUrl('llms.txt'),
            'llms_full_txt' => $this->buildRootFileUrl('llms-full.txt'),
            'llms_json' => $this->buildRootFileUrl('llms.json'),
        ];
    }

    public function buildRootFileUrl(string $filename): string
    {
        return rtrim(Uri::root(), '/') . '/' . ltrim($filename, '/');
    }

    public function buildMenuItemUrl(int $itemId): string
    {
        if ($itemId <= 0) {
            return '';
        }

        $item = Factory::getApplication()->getMenu('site')->getItem($itemId);

        if (!$item instanceof MenuItem) {
            return '';
        }

        $link = 'index.php?Itemid=' . $item->id;
        $language = trim((string) ($item->language ?? ''));

        if ($language !== '' && $language !== '*') {
            $link .= '&lang=' . urlencode($language);
        }

        return Route::link('site', $link, false, Route::TLS_IGNORE, true);
    }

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
