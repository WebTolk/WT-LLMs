<?php

/**
 * Check the shipped PHP against the supplied Joomla installation, without opening its database.
 * Usage: php tests/joomla-api.php /path/to/joomla
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit;
}

$joomla = realpath($argv[1] ?? '');

if (!$joomla || !is_file($joomla . '/libraries/src/Version.php')) {
    fwrite(STDERR, "Pass the root directory of an installed Joomla site.\n");
    exit(2);
}

// Joomla requires both constants before loading the site paths in this CLI entry point.
// phpcs:disable PSR1.Files.SideEffects
define('_JEXEC', 1);
define('JPATH_BASE', $joomla);
// phpcs:enable PSR1.Files.SideEffects
require JPATH_BASE . '/includes/defines.php';
require JPATH_LIBRARIES . '/vendor/autoload.php';

$root     = dirname(__DIR__);
$files    = [$root . '/script.php'];
$failures = [];

foreach (['com_wtllms', 'plg_system_wtllmsadminmenu', 'plg_system_wtmdsitealternateversion', 'plg_webservices_wtllms'] as $folder) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/' . $folder)) as $file) {
        if ($file->getExtension() === 'php') {
            $files[] = $file->getPathname();
        }
    }
}

// PHPStan cannot see string-dispatched helpers or deprecated arguments of otherwise current methods.
$patterns = [
    'legacy error handling'   => '~(?:->|::)(?:getErrors?|setError)\s*\(~i',
    'legacy database access'  => '~(?:->|::)(?:getDbo|setDbo)\s*\(~i',
    'new query argument'      => '~->getQuery\s*\(\s*(?:true|1)\s*\)~i',
    'query offset and limit'  => '~->setQuery\s*\(\s*\$\w+\s*,~i',
    'plugin dispatcher'       => '~\$plugin->setDispatcher\s*\(~i',
    'legacy toolbar'          => '~Toolbar::getInstance\s*\(~i',
    'legacy event dispatch'   => '~->triggerEvent\s*\(~i',
    'legacy language lookup'  => '~->_\s*\(~',
    'legacy resource loading' => '~HTMLHelper::_\s*\(\s*[\x27"](?:behavior\.|script[\x27"]|stylesheet[\x27"])~i',
];

foreach ($files as $file) {
    $code = file_get_contents($file);
    $path = str_replace('\\', '/', substr($file, strlen($root) + 1));

    foreach ($patterns as $description => $pattern) {
        if (preg_match($pattern, $code)) {
            $failures[] = "$path - $description";
        }
    }

    if (str_contains($path, '/src/View/') && preg_match('~\$this->get\s*\(~', $code)) {
        $failures[] = "$path - legacy view getter";
    }

    preg_match_all('~^use (Joomla\\\\[\w\\\\]+)(?: as (\w+))?;~m', $code, $imports, PREG_SET_ORDER);

    foreach ($imports as $import) {
        $class = $import[1];
        $alias = $import[2] ?? substr($class, strrpos($class, '\\') + 1);

        if (!class_exists($class) && !interface_exists($class) && !trait_exists($class)) {
            $failures[] = "$path - unavailable $class";
            continue;
        }

        $reflection = new ReflectionClass($class);

        if (str_contains((string) $reflection->getDocComment(), '@deprecated')) {
            $failures[] = "$path - deprecated $class";
        }

        preg_match_all('~\b' . preg_quote($alias, '~') . '::(\w+)\s*\(~', $code, $calls);

        foreach (array_unique($calls[1]) as $method) {
            if (!$reflection->hasMethod($method) || str_contains((string) $reflection->getMethod($method)->getDocComment(), '@deprecated')) {
                $failures[] = "$path - unavailable or deprecated $class::$method";
            }
        }
    }
}

foreach ($failures as $failure) {
    fwrite(STDERR, $failure . "\n");
}

printf("Joomla %s, %d PHP files, %d findings.\n", (new Joomla\CMS\Version())->getShortVersion(), count($files), count($failures));
exit($failures === [] ? 0 : 1);
