<?php

/**
 * Guest HTTP regression test for a published SEF article with a breadcrumb trail.
 * Usage: php tests/markdown-e2e.php https://example.test/article Home
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}

$url  = $argv[1] ?? '';
$home = $argv[2] ?? '';

if (!preg_match('~^https?://[^/?#]+/[^?#]*[^/?#]$~i', $url) || $home === '') {
    fwrite(STDERR, "Pass a SEF article URL without query, fragment or trailing slash, and its translated home label.\n");
    exit(2);
}

$checkResponse = static function (string $url, string $accept, bool $markdown, string $canonical) use ($home): void {
    $request = curl_init($url);
    curl_setopt_array($request, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_HTTPHEADER     => ['Accept: ' . $accept],
        CURLOPT_TIMEOUT        => 60,
    ]);

    $response = curl_exec($request);

    if ($response === false) {
        throw new RuntimeException(curl_error($request));
    }

    $headers = substr($response, 0, curl_getinfo($request, CURLINFO_HEADER_SIZE));
    $body    = substr($response, strlen($headers));
    $type    = $markdown ? 'text/markdown' : 'text/html';

    if (
        curl_getinfo($request, CURLINFO_RESPONSE_CODE) !== 200
        || !str_starts_with((string) curl_getinfo($request, CURLINFO_CONTENT_TYPE), $type)
        || !preg_match('/^Vary:[ \t]*(?:[^,\r\n]+,[ \t]*)*Accept[ \t]*(?:,|\r?$)/im', $headers)
    ) {
        throw new RuntimeException("Expected 200 $type and Vary: Accept for $url ($accept)");
    }

    if (!$markdown) {
        if (!preg_match('/<html\b/i', $body) || stripos($headers, 'X-Markdown-Tokens:') !== false) {
            throw new RuntimeException("Expected HTML without Markdown headers for $url");
        }

        return;
    }

    if (
        !str_starts_with($body, "---\n")
        || !str_contains($body, 'url: "' . $canonical . '"')
        || !str_contains($body, "## Breadcrumbs\n\n[$home](")
        || str_contains($body, 'PLG_SYSTEM_WTMDSITEALTERNATEVERSION_HOME_LABEL')
        || !preg_match('/^X-Markdown-Tokens:\s*[1-9]\d*/im', $headers)
        || !str_contains($headers, '<' . $canonical . '>; rel="canonical"')
    ) {
        throw new RuntimeException("Invalid Markdown, canonical URL or breadcrumbs for $url ($accept)");
    }
};

// Use a different key for each cold start. Keep the query identical across representations.
foreach (['html', 'suffix', 'accept', 'query'] as $first) {
    $query     = '?wtcheck=' . bin2hex(random_bytes(6));
    $canonical = $url . $query;
    $variants  = [
        'html'   => [$canonical, 'text/html', false],
        'suffix' => [$url . '.md' . $query, 'text/html', true],
        'accept' => [$canonical, 'text/markdown', true],
        'query'  => [$canonical . '&markdown=1', 'text/html', true],
    ];

    foreach ([$first, 'html', 'suffix', 'accept', 'query', 'html'] as $mode) {
        [$target, $accept, $markdown] = $variants[$mode];
        $checkResponse($target, $accept, $markdown, $canonical);
    }

    echo "PASS $first first\n";
}
