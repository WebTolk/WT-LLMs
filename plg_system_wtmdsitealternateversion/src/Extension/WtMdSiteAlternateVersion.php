<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.wtmdsitealternateversion
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Plugin\System\WtMdSiteAlternateVersion\Extension;

defined('_JEXEC') or die;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Event\Application\AfterInitialiseEvent;
use Joomla\CMS\Event\Application\AfterRenderEvent;
use Joomla\CMS\Event\Application\BeforeCompileHeadEvent;
use Joomla\CMS\Event\Application\BeforeRenderEvent;
use Joomla\CMS\Event\Model\AfterChangeStateEvent;
use Joomla\CMS\Event\Model\AfterDeleteEvent;
use Joomla\CMS\Event\Model\AfterSaveEvent;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;
use Throwable;

final class WtMdSiteAlternateVersion extends CMSPlugin implements SubscriberInterface
{
    private const CACHE_GROUP = 'plg_system_wtmdsitealternateversion_markdown';

    protected $autoloadLanguage = true;

    private bool $markdownRequest = false;

    private bool $suffixRequest = false;

    private string $componentBuffer = '';

    public function __construct(
        array $config,
        private readonly CacheControllerFactoryInterface $cacheControllerFactory
    ) {
        parent::__construct($config);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterInitialise'    => 'handleAfterInitialise',
            'onBeforeRender'       => 'handleBeforeRender',
            'onBeforeCompileHead'  => 'handleBeforeCompileHead',
            'onAfterRender'        => 'handleAfterRender',
            'onContentAfterSave'   => 'clearMarkdownCache',
            'onContentAfterDelete' => 'clearMarkdownCache',
            'onContentChangeState' => 'clearMarkdownCache',
        ];
    }

    public function handleAfterInitialise(AfterInitialiseEvent $event): void
    {
        $app = $event->getApplication();

        if (!$this->shouldRunForApplication($app)) {
            return;
        }

        $this->markdownRequest = $this->isMarkdownRequest();

        if ($this->suffixRequest) {
            $this->stripMarkdownSuffixFromRequest();
        }
    }

    public function handleBeforeRender(BeforeRenderEvent $event): void
    {
        $app = $event->getApplication();

        if (!$this->shouldRunForApplication($app) || !$this->isMarkdownRequest()) {
            return;
        }

        try {
            $document = $app->getDocument();

            if (method_exists($document, 'getBuffer')) {
                $buffer = (string) $document->getBuffer('component');

                if (trim($buffer) !== '') {
                    $this->componentBuffer = $buffer;
                }
            }
        } catch (Throwable) {
            $this->componentBuffer = '';
        }
    }

    public function handleBeforeCompileHead(BeforeCompileHeadEvent $event): void
    {
        $app = $event->getApplication();

        if (
            !$this->shouldRunForApplication($app)
            || !$this->paramBool('add_alternate_link', true)
            || $this->isMarkdownRequest()
        ) {
            return;
        }

        $document = $event->getDocument();

        if (!method_exists($document, 'addHeadLink')) {
            return;
        }

        $document->addHeadLink($this->getMarkdownUrl(), 'alternate', 'rel', ['type' => 'text/markdown']);
        $document->addHeadLink('/llms.txt', 'llms-txt', 'rel', ['type' => 'text/plain']);
        $document->addHeadLink('/llms.json', 'alternate', 'rel', ['type' => 'application/json', 'title' => 'llms.json']);
    }

    public function handleAfterRender(AfterRenderEvent $event): void
    {
        $app = $event->getApplication();

        if (!$this->shouldRunForApplication($app)) {
            return;
        }

        if (!$this->isMarkdownRequest()) {
            $this->addLlmsPageLinksBlock($app);

            return;
        }

        $canonicalUrl = $this->getCanonicalUrl();
        $cacheKey     = $this->getCacheKey($canonicalUrl);
        $useCache     = $this->canUseCache($app);
        $markdown     = null;

        if ($useCache) {
            $cached = $this->readCache($cacheKey);

            if (is_string($cached) && trim($cached) !== '') {
                $markdown = $cached;
            }
        }

        if ($markdown === null) {
            $html     = (string) $app->getBody();
            $source   = $this->getSourceHtml($html);
            $metadata = $this->getMetadata($html, $canonicalUrl);
            $breadcrumbs = $this->renderBreadcrumbs();
            $content  = $this->htmlToMarkdown($source, $canonicalUrl);
            $jsonLd   = $this->paramBool('include_jsonld', true) ? $this->extractJsonLd($html) : [];
            $markdown = $this->buildMarkdownDocument($metadata, $breadcrumbs, $content, $jsonLd);

            if ($useCache) {
                $this->writeCache($cacheKey, $markdown);
            }
        }

        $this->setMarkdownHeaders($canonicalUrl, $markdown);
        $app->setBody($markdown);
    }

    public function clearMarkdownCache(
        AfterSaveEvent|AfterDeleteEvent|AfterChangeStateEvent $event
    ): void {
        unset($event);

        if (!$this->paramBool('enable_cache', true)) {
            return;
        }

        try {
            $this->cacheControllerFactory
                ->createCacheController('output', ['defaultgroup' => self::CACHE_GROUP])
                ->clean(self::CACHE_GROUP);
        } catch (Throwable) {
        }
    }

    private function shouldRunForApplication(object $app): bool
    {
        return $this->paramBool('enabled_markdown', true)
            && method_exists($app, 'isClient')
            && $app->isClient('site');
    }

    private function isMarkdownRequest(): bool
    {
        if ($this->markdownRequest) {
            return true;
        }

        $app   = $this->getApplication();
        $input = $app->getInput();
        $path  = Uri::getInstance()->getPath();

        $this->suffixRequest = (bool)preg_match('/\.md$/i', $path);

        if ($this->suffixRequest || $input->getBool('markdown', false)) {
            $this->markdownRequest = true;

            return true;
        }

        $accept = strtolower($input->server->getString('HTTP_ACCEPT', ''));

        foreach (explode(',', $accept) as $type) {
            if (trim(strtok($type, ';')) === 'text/markdown') {
                $this->markdownRequest = true;

                return true;
            }
        }

        return false;
    }

    private function stripMarkdownSuffixFromRequest(): void
    {
        $uri  = Uri::getInstance();
        $path = $uri->getPath();

        if (!preg_match('/\.md$/i', $path)) {
            return;
        }

        $path = preg_replace('/\.md$/i', '', $path) ?: '/';

        if (in_array($path, ['/index', '/index.php'], true)) {
            $path = '/';
        }

        $uri->setPath($path);

        $requestUri = $path . ($uri->getQuery() !== '' ? '?' . $uri->getQuery() : '');
        $this->getApplication()->getInput()->server->set('REQUEST_URI', $requestUri);
    }

    private function getSourceHtml(string $fullHtml): string
    {
        $method = (string) $this->params->get('extraction_method', 'component');

        if ($method === 'component' && trim($this->componentBuffer) !== '') {
            return $this->componentBuffer;
        }

        if ($method === 'selector') {
            $selector = trim((string) $this->params->get('css_selector', ''));

            if ($selector !== '') {
                $selected = $this->selectFirstHtml($fullHtml, $selector);

                if (trim($selected) !== '') {
                    return $selected;
                }
            }
        }

        return $this->bodyInnerHtml($fullHtml);
    }

    /**
     * @return array{title: string, description: string, url: string, date: string, language: string}
     */
    private function getMetadata(string $html, string $canonicalUrl): array
    {
        $app      = $this->getApplication();
        $document = $app->getDocument();
        $title    = method_exists($document, 'getTitle') ? trim((string) $document->getTitle()) : '';
        $desc     = method_exists($document, 'getDescription') ? trim((string) $document->getDescription()) : '';

        if ($title === '' || $desc === '') {
            $dom   = $this->loadHtml($html);
            $xpath = $dom ? new DOMXPath($dom) : null;

            if ($title === '' && $xpath) {
                $titleNode = $xpath->query('//title')->item(0);
                $title     = $titleNode ? trim($titleNode->textContent) : '';
            }

            if ($desc === '' && $xpath) {
                $descNode = $xpath->query(
                    '//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "description"]/@content'
                )->item(0);
                $desc     = $descNode ? trim($descNode->nodeValue) : '';
            }
        }

        $language = method_exists($app, 'getLanguage') ? $app->getLanguage()->getTag() : '';

        return [
            'title'       => $title,
            'description' => $desc,
            'url'         => $canonicalUrl,
            'date'        => $this->extractDate($html),
            'language'    => $language !== '' ? $language : 'und',
        ];
    }

    private function extractDate(string $html): string
    {
        $dom = $this->loadHtml($html);

        if ($dom) {
            $xpath = new DOMXPath($dom);
            $query = implode(' | ', [
                '//meta[@property = "article:published_time"]/@content',
                '//meta[@property = "article:modified_time"]/@content',
                '//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "date"]/@content',
                '//time[@datetime]/@datetime',
            ]);

            $node = $xpath->query($query)->item(0);

            if ($node && trim($node->nodeValue) !== '') {
                return date(DATE_ATOM, strtotime(trim($node->nodeValue)) ?: time());
            }
        }

        return date(DATE_ATOM);
    }

    private function htmlToMarkdown(string $html, string $baseUrl): string
    {
        $dom = $this->loadHtml($html);

        if (!$dom) {
            return trim(strip_tags($html));
        }

        $this->removeNoise($dom);
        $this->removeConfiguredSelectors($dom);
        $this->absolutizeUrls($dom, $baseUrl);

        $body = $dom->getElementsByTagName('body')->item(0);
        $root = $body ?: $dom->documentElement;

        return $this->normalizeMarkdown($this->childrenToMarkdown($root));
    }

    private function renderBreadcrumbs(): string
    {
        $app = $this->getApplication();

        if (
            !method_exists($app, 'getPathway')
            || !method_exists($app, 'getMenu')
            || !method_exists($app, 'getLanguage')
        ) {
            return '';
        }

        try {
            $items = $app->getPathway()->getPathway();
        } catch (Throwable) {
            return '';
        }

        $crumbs = $this->pathwayItemsToBreadcrumbs($items);
        $home = $this->getHomeBreadcrumb();

        if ($home !== null) {
            array_unshift($crumbs, $home);
        }

        if (
            isset($crumbs[0], $crumbs[1])
            && $crumbs[0]['link'] !== ''
            && $crumbs[0]['link'] === $crumbs[1]['link']
        ) {
            unset($crumbs[1]);
            $crumbs = array_values($crumbs);
        }

        if ($crumbs === []) {
            return '';
        }

        $lastKey = array_key_last($crumbs);
        $items = [];

        foreach ($crumbs as $key => $crumb) {
            if ($crumb['name'] === '') {
                continue;
            }

            if ($key !== $lastKey && $crumb['link'] !== '') {
                $items[] = '[' . $this->escapeMarkdownText($crumb['name']) . '](' . $this->routeBreadcrumbLink($crumb['link']) . ')';

                continue;
            }

            $items[] = $this->escapeMarkdownText($crumb['name']);
        }

        return $items !== [] ? "## Breadcrumbs\n\n" . implode(' > ', $items) : '';
    }

    /**
     * @param array<int, object> $items
     *
     * @return list<array{name: string, link: string}>
     */
    private function pathwayItemsToBreadcrumbs(array $items): array
    {
        $crumbs = [];

        foreach ($items as $item) {
            $crumbs[] = [
                'name' => $this->decodeBreadcrumbName((string) ($item->name ?? '')),
                'link' => (string) ($item->link ?? ''),
            ];
        }

        return $crumbs;
    }

    /**
     * @return array{name: string, link: string}|null
     */
    private function getHomeBreadcrumb(): ?array
    {
        $app = $this->getApplication();

        try {
            $menu = $app->getMenu();
            $home = Multilanguage::isEnabled()
                ? $menu->getDefault($app->getLanguage()->getTag())
                : $menu->getDefault();
        } catch (Throwable) {
            return null;
        }

        if (!is_object($home) || empty($home->link) || empty($home->id)) {
            return null;
        }

        $language = $app->getLanguage();
        $language->load('mod_breadcrumbs', JPATH_SITE . '/modules/mod_breadcrumbs');

        $name = Text::_('MOD_BREADCRUMBS_HOME');

        if ($name === 'MOD_BREADCRUMBS_HOME') {
            $name = Text::_('JHOME');
        }

        return [
            'name' => $this->decodeBreadcrumbName($name),
            'link' => $home->link . '&Itemid=' . $home->id,
        ];
    }

    private function routeBreadcrumbLink(string $link): string
    {
        try {
            return Route::_($link, false, Route::TLS_IGNORE, true);
        } catch (Throwable) {
            return $this->absoluteUrl($link, $this->getCanonicalUrl());
        }
    }

    private function decodeBreadcrumbName(string $name): string
    {
        return $this->normalizeInline(html_entity_decode(stripslashes($name), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private function loadHtml(string $html): ?DOMDocument
    {
        $previous = libxml_use_internal_errors(true);
        $dom      = new DOMDocument('1.0', 'UTF-8');
        $loaded   = $dom->loadHTML(
            '<?xml encoding="utf-8" ?><!DOCTYPE html><html lang="en"><body>' . $html . '</body></html>',
            LIBXML_NONET | LIBXML_COMPACT
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $loaded ? $dom : null;
    }

    private function removeNoise(DOMDocument $dom): void
    {
        $xpath = new DOMXPath($dom);
        $query = implode(' | ', [
            '//script',
            '//style',
            '//noscript',
            '//template',
            '//nav',
            '//form',
            '//button',
            '//input',
            '//select',
            '//textarea',
            '//iframe',
            '//svg',
            '//canvas',
            '//*[@hidden]',
            '//*[contains(concat(" ", normalize-space(@class), " "), " visually-hidden ")]',
        ]);

        $this->removeXPathNodes($xpath, $query);
    }

    private function removeConfiguredSelectors(DOMDocument $dom): void
    {
        $selectors = trim((string) $this->params->get('strip_selectors', ''));

        if ($selectors === '') {
            return;
        }

        $xpath = new DOMXPath($dom);

        foreach ($this->selectorListToXPaths($selectors) as $query) {
            $this->removeXPathNodes($xpath, $query);
        }
    }

    private function removeXPathNodes(DOMXPath $xpath, string $query): void
    {
        $nodes = $xpath->query($query);

        if (!$nodes) {
            return;
        }

        $remove = [];

        foreach ($nodes as $node) {
            $remove[] = $node;
        }

        foreach ($remove as $node) {
            $node->parentNode?->removeChild($node);
        }
    }

    private function absolutizeUrls(DOMDocument $dom, string $baseUrl): void
    {
        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query('//*[@href or @src]');

        if (!$nodes) {
            return;
        }

        foreach ($nodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            foreach (['href', 'src'] as $attribute) {
                if ($node->hasAttribute($attribute)) {
                    $node->setAttribute($attribute, $this->absoluteUrl($node->getAttribute($attribute), $baseUrl));
                }
            }
        }
    }

    private function childrenToMarkdown(DOMNode $node): string
    {
        $markdown = '';

        foreach ($node->childNodes as $child) {
            $markdown .= $this->nodeToMarkdown($child);
        }

        return $markdown;
    }

    private function nodeToMarkdown(DOMNode $node): string
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            return preg_replace('/\s+/u', ' ', $node->textContent) ?? $node->textContent;
        }

        if (!$node instanceof DOMElement) {
            return '';
        }

        $name    = strtolower($node->nodeName);
        $content = trim($this->childrenToMarkdown($node));

        if ($content === '' && !in_array($name, ['br', 'hr', 'img'], true)) {
            return '';
        }

        return match ($name) {
            'h1'                                                         => "\n\n# " . $content . "\n\n",
            'h2'                                                         => "\n\n## " . $content . "\n\n",
            'h3'                                                         => "\n\n### " . $content . "\n\n",
            'h4'                                                         => "\n\n#### " . $content . "\n\n",
            'h5'                                                         => "\n\n##### " . $content . "\n\n",
            'h6'                                                         => "\n\n###### " . $content . "\n\n",
            'p', 'div', 'section', 'article', 'main', 'header', 'footer' => "\n\n" . $content . "\n\n",
            'br'                                                         => "\n",
            'hr'                                                         => "\n\n---\n\n",
            'strong', 'b'                                                => '**' . $content . '**',
            'em', 'i'                                                    => '*' . $content . '*',
            'code'                                                       => '`' . str_replace(
                    '`',
                    '\`',
                    $content
                ) . '`',
            'pre'                                                        => "\n\n```\n" . trim(
                    $node->textContent
                ) . "\n```\n\n",
            'blockquote'                                                 => "\n\n" . $this->prefixLines(
                    $content,
                    '> '
                ) . "\n\n",
            'a'                                                          => $this->linkMarkdown($node, $content),
            'img'                                                        => $this->imageMarkdown($node),
            'ul'                                                         => "\n" . $this->listMarkdown(
                    $node,
                    false
                ) . "\n",
            'ol'                                                         => "\n" . $this->listMarkdown(
                    $node,
                    true
                ) . "\n",
            'table'                                                      => "\n\n" . $this->tableMarkdown(
                    $node
                ) . "\n\n",
            default                                                      => $content,
        };
    }

    private function linkMarkdown(DOMElement $node, string $content): string
    {
        $href = trim($node->getAttribute('href'));

        if ($href === '') {
            return $content;
        }

        $text = $content !== '' ? $content : $href;

        return '[' . $this->escapeMarkdownText($text) . '](' . $href . ')';
    }

    private function imageMarkdown(DOMElement $node): string
    {
        $src = trim($node->getAttribute('src'));

        if ($src === '') {
            return '';
        }

        return '![' . $this->escapeMarkdownText(trim($node->getAttribute('alt'))) . '](' . $src . ')';
    }

    private function listMarkdown(DOMElement $node, bool $ordered): string
    {
        $lines = [];
        $index = 1;

        foreach ($node->childNodes as $child) {
            if (!$child instanceof DOMElement || strtolower($child->nodeName) !== 'li') {
                continue;
            }

            $text    = $this->normalizeInline(trim($this->childrenToMarkdown($child)));
            $prefix  = $ordered ? $index . '. ' : '- ';
            $lines[] = $prefix . str_replace("\n", "\n  ", $text);
            $index++;
        }

        return implode("\n", $lines);
    }

    private function tableMarkdown(DOMElement $table): string
    {
        $rows = [];

        foreach ($table->getElementsByTagName('tr') as $tr) {
            $cells = [];

            foreach ($tr->childNodes as $cell) {
                if (!$cell instanceof DOMElement || !in_array(strtolower($cell->nodeName), ['td', 'th'], true)) {
                    continue;
                }

                $cells[] = $this->normalizeInline(trim($this->childrenToMarkdown($cell)));
            }

            if ($cells !== []) {
                $rows[] = $cells;
            }
        }

        if ($rows === []) {
            return '';
        }

        $markdown = '| ' . implode(' | ', $rows[0]) . " |\n";
        $markdown .= '| ' . implode(' | ', array_fill(0, count($rows[0]), '---')) . " |\n";

        foreach (array_slice($rows, 1) as $row) {
            $markdown .= '| ' . implode(' | ', $row) . " |\n";
        }

        return trim($markdown);
    }

    private function buildMarkdownDocument(array $metadata, string $breadcrumbs, string $content, array $jsonLd): string
    {
        $frontmatter = [
            '---',
            'title: ' . $this->yamlValue($metadata['title']),
            'description: ' . $this->yamlValue($metadata['description']),
            'url: ' . $this->yamlValue($metadata['url']),
            'date: ' . $this->yamlValue($metadata['date']),
            'language: ' . $this->yamlValue($metadata['language']),
            '---',
            '',
        ];

        $parts = [implode("\n", $frontmatter), trim($breadcrumbs), trim($content)];

        if ($jsonLd !== []) {
            $schema = ["## JSON-LD Schema"];

            foreach ($jsonLd as $json) {
                $schema[] = "```json\n" . trim($json) . "\n```";
            }

            $parts[] = implode("\n\n", $schema);
        }

        return $this->normalizeMarkdown(implode("\n\n", array_filter($parts, static fn($part) => trim($part) !== ''))
            ) . "\n";
    }

    /**
     * @return list<string>
     */
    private function extractJsonLd(string $html): array
    {
        $dom = $this->loadHtml($html);

        if (!$dom) {
            return [];
        }

        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query(
            '//script[translate(@type, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "application/ld+json"]'
        );
        $items = [];

        if (!$nodes) {
            return [];
        }

        foreach ($nodes as $node) {
            $json = trim(html_entity_decode($node->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

            if ($json === '') {
                continue;
            }

            $decoded = json_decode($json, true);
            $items[] = json_last_error() === JSON_ERROR_NONE
                ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : $json;
        }

        return array_values(array_filter($items, 'is_string'));
    }

    private function selectFirstHtml(string $html, string $selectors): string
    {
        $dom = $this->loadHtml($html);

        if (!$dom) {
            return '';
        }

        $xpath = new DOMXPath($dom);

        foreach ($this->selectorListToXPaths($selectors) as $query) {
            $node = $xpath->query($query)->item(0);

            if ($node instanceof DOMNode) {
                return $dom->saveHTML($node) ?: '';
            }
        }

        return '';
    }

    private function bodyInnerHtml(string $html): string
    {
        $dom = $this->loadHtml($html);

        if (!$dom) {
            return $html;
        }

        $body = $dom->getElementsByTagName('body')->item(0);

        if (!$body) {
            return $html;
        }

        $inner = '';

        foreach ($body->childNodes as $child) {
            $inner .= $dom->saveHTML($child);
        }

        return $inner;
    }

    /**
     * @return list<string>
     */
    private function selectorListToXPaths(string $selectors): array
    {
        $paths = [];

        foreach (explode(',', $selectors) as $selector) {
            $selector = trim($selector);

            if ($selector === '') {
                continue;
            }

            $tokens = preg_split('/\s+/', $selector) ?: [];
            $path   = '';

            foreach ($tokens as $token) {
                $path .= '//' . $this->selectorTokenToXPath($token);
            }

            if ($path !== '') {
                $paths[] = $path;
            }
        }

        return $paths;
    }

    private function selectorTokenToXPath(string $token): string
    {
        if (!preg_match('/^([a-zA-Z][a-zA-Z0-9_-]*)?((?:[#.][a-zA-Z0-9_-]+)*)$/', $token, $matches)) {
            return '*[false()]';
        }

        $tag        = $matches[1] !== '' ? strtolower($matches[1]) : '*';
        $conditions = [];

        if (preg_match_all('/([#.])([a-zA-Z0-9_-]+)/', $matches[2], $parts, PREG_SET_ORDER)) {
            foreach ($parts as $part) {
                if ($part[1] === '#') {
                    $conditions[] = '@id = ' . $this->xpathLiteral($part[2]);
                } else {
                    $conditions[] = 'contains(concat(" ", normalize-space(@class), " "), ' . $this->xpathLiteral(
                            ' ' . $part[2] . ' '
                        ) . ')';
                }
            }
        }

        return $tag . ($conditions !== [] ? '[' . implode(' and ', $conditions) . ']' : '');
    }

    private function xpathLiteral(string $value): string
    {
        if (!str_contains($value, "'")) {
            return "'" . $value . "'";
        }

        if (!str_contains($value, '"')) {
            return '"' . $value . '"';
        }

        $parts = array_map(static fn($part) => "'" . $part . "'", explode("'", $value));

        return 'concat(' . implode(', "\'", ', $parts) . ')';
    }

    private function getCanonicalUrl(): string
    {
        $uri  = clone Uri::getInstance();
        $path = $uri->getPath();

        if (preg_match('/\.md$/i', $path)) {
            $path = preg_replace('/\.md$/i', '', $path) ?: '/';

            if (in_array($path, ['/index', '/index.php'], true)) {
                $path = '/';
            }

            $uri->setPath($path);
        }

        parse_str($uri->getQuery(), $query);
        unset($query['markdown'], $query['force_update']);
        $uri->setQuery(http_build_query($query));

        return $uri->toString(['scheme', 'host', 'port', 'path', 'query']);
    }

    private function getMarkdownUrl(): string
    {
        $app = $this->getApplication();
        $uri = clone Uri::getInstance();

        parse_str($uri->getQuery(), $query);
        unset($query['markdown'], $query['force_update']);

        $path = $uri->getPath();

        if ($app->get('sef') && $path !== '' && $path !== '/') {
            $uri->setPath(preg_match('/\.md$/i', $path) ? $path : rtrim($path, '/') . '.md');
        } else {
            $query['markdown'] = 1;
        }

        $uri->setQuery(http_build_query($query));

        return $uri->toString(['scheme', 'host', 'port', 'path', 'query']);
    }

    private function addLlmsPageLinksBlock(object $app): void
    {
        if (!$this->paramBool('add_llms_page_links', false)) {
            return;
        }

        $document = $app->getDocument();

        if (method_exists($document, 'getType') && $document->getType() !== 'html') {
            return;
        }

        $html = (string) $app->getBody();

        if (trim($html) === '') {
            return;
        }

        $position = (string) $this->params->get('llms_page_links_position', 'bottom');
        $block    = $this->buildLlmsPageLinksBlock();

        $app->setBody($this->injectLlmsPageLinksBlock($html, $block, $position));
    }

    private function buildLlmsPageLinksBlock(): string
    {
        $root = rtrim(Uri::root(), '/');
        $rows = [
            [Text::_('PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS_CANONICAL'), $this->getCanonicalUrl()],
            [Text::_('PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS_LLMS_TXT'), $root . '/llms.txt'],
            [Text::_('PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS_FULL_TXT'), $root . '/llms-full.txt'],
            [Text::_('PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS_JSON'), $root . '/llms.json'],
        ];

        $html = [
            '<section class="wt-llms-page-links" aria-label="' . $this->escapeHtmlAttribute(Text::_('PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS_ARIA')) . '">',
            '    <dl>',
        ];

        foreach ($rows as [$label, $url]) {
            $escapedUrl = $this->escapeHtmlAttribute($url);

            $html[] = '        <div>';
            $html[] = '            <dt>' . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</dt>';
            $html[] = '            <dd><a href="' . $escapedUrl . '">' . htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a></dd>';
            $html[] = '        </div>';
        }

        $html[] = '    </dl>';
        $html[] = '</section>';

        return implode("\n", $html);
    }

    private function injectLlmsPageLinksBlock(string $html, string $block, string $position): string
    {
        if ($position === 'top') {
            $updated = preg_replace_callback(
                '/<body\b[^>]*>/i',
                static fn(array $matches): string => $matches[0] . "\n" . $block,
                $html,
                1,
                $count
            );

            return $count > 0 && is_string($updated) ? $updated : $block . "\n" . $html;
        }

        $updated = preg_replace_callback(
            '/<\/body>/i',
            static fn(): string => $block . "\n</body>",
            $html,
            1,
            $count
        );

        return $count > 0 && is_string($updated) ? $updated : $html . "\n" . $block;
    }

    private function getCacheKey(string $canonicalUrl): string
    {
        $language = method_exists($this->getApplication(), 'getLanguage')
            ? $this->getApplication()->getLanguage()->getTag()
            : '';

        return 'md:' . hash('sha256', implode('|', [
                $canonicalUrl,
                $language,
                (string) $this->params->get('extraction_method', 'component'),
                (string) $this->params->get('css_selector', ''),
            ]));
    }

    private function canUseCache(object $app): bool
    {
        if (!$this->paramBool('enable_cache', true)) {
            return false;
        }

        if (!method_exists($app, 'getIdentity')) {
            return false;
        }

        return (bool) $app->getIdentity()->guest;
    }

    private function readCache(string $cacheKey): mixed
    {
        try {
            $cache = $this->cacheControllerFactory->createCacheController(
                'output',
                ['defaultgroup' => self::CACHE_GROUP]
            );
            $cache->setCaching(true);

            return $cache->contains($cacheKey) ? $cache->get($cacheKey) : false;
        } catch (Throwable) {
            return false;
        }
    }

    private function writeCache(string $cacheKey, string $markdown): void
    {
        try {
            $cache = $this->cacheControllerFactory->createCacheController(
                'output',
                ['defaultgroup' => self::CACHE_GROUP]
            );
            $cache->setCaching(true);
            $cache->store($markdown, $cacheKey);
        } catch (Throwable) {
        }
    }

    private function setMarkdownHeaders(string $canonicalUrl, string $markdown): void
    {
        $app = $this->getApplication();

        $app->setHeader('Content-Type', 'text/markdown; charset=utf-8', true);
        $app->setHeader('X-Markdown-Tokens', (string) $this->estimateTokens($markdown), true);
        $app->setHeader('Vary', 'Accept', false);
        $app->setHeader('X-Robots-Tag', 'noindex, nofollow', true);
        $app->setHeader('Link', '<' . $canonicalUrl . '>; rel="canonical"', true);
    }

    private function estimateTokens(string $markdown): int
    {
        $divisor = max(1, (int) $this->params->get('token_divisor', 4));
        $text    = preg_replace('/\s+/u', ' ', trim($markdown)) ?? trim($markdown);

        return max(1, (int)ceil(mb_strlen($text) / $divisor));
    }

    private function absoluteUrl(string $url, string $baseUrl): string
    {
        $url = trim($url);

        if (
            $url === ''
            || str_starts_with($url, '#')
            || preg_match('#^(?:[a-z][a-z0-9+.-]*:)?//#i', $url)
            || preg_match('#^(?:mailto|tel|data):#i', $url)
        ) {
            if (str_starts_with($url, '//')) {
                $scheme = parse_url($baseUrl, PHP_URL_SCHEME) ?: 'https';

                return $scheme . ':' . $url;
            }

            return $url;
        }

        $parts = parse_url($baseUrl);
        $root  = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '');
        $root  .= isset($parts['port']) ? ':' . $parts['port'] : '';

        if (str_starts_with($url, '/')) {
            return $root . $url;
        }

        $basePath = $parts['path'] ?? '/';
        $basePath = rtrim(str_replace('\\', '/', dirname($basePath)), '/');

        return $root . ($basePath !== '' ? $basePath : '') . '/' . $url;
    }

    private function escapeHtmlAttribute(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function yamlValue(string $value): string
    {
        return '"' . str_replace(['\\', '"', "\r", "\n"], ['\\\\', '\"', ' ', ' '], $value) . '"';
    }

    private function prefixLines(string $text, string $prefix): string
    {
        return implode("\n", array_map(static fn($line) => $prefix . $line, preg_split('/\R/', $text) ?: []));
    }

    private function escapeMarkdownText(string $text): string
    {
        return str_replace(['[', ']'], ['\[', '\]'], $text);
    }

    private function normalizeInline(string $text): string
    {
        return trim(preg_replace('/[ \t]+/u', ' ', str_replace("\n", ' ', $text)) ?? $text);
    }

    private function normalizeMarkdown(string $markdown): string
    {
        $markdown = str_replace(["\r\n", "\r"], "\n", $markdown);
        $lines    = array_map('rtrim', explode("\n", $markdown));
        $markdown = implode("\n", $lines);
        $markdown = preg_replace("/\n{3,}/", "\n\n", $markdown) ?? $markdown;

        return trim($markdown);
    }

    private function paramBool(string $name, bool $default): bool
    {
        return (bool) (int) $this->params->get($name, $default ? 1 : 0);
    }
}
