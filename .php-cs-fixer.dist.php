<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in([
        __DIR__ . '/com_wtllms',
        __DIR__ . '/plg_system_wtllmsadminmenu',
        __DIR__ . '/plg_system_wtmdsitealternateversion',
        __DIR__ . '/plg_webservices_wtllms',
    ])
    ->append([__DIR__ . '/script.php', ...glob(__DIR__ . '/tests/*.php')]);

return (new Config())
    ->setFinder($finder)
    ->setRiskyAllowed(false)
    ->setUsingCache(false)
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'binary_operator_spaces' => [
            'operators' => ['=>' => 'align_single_space_minimal', '=' => 'align', '??=' => 'align'],
        ],
        'concat_space' => ['spacing' => 'one'],
        'no_unused_imports' => true,
        'ordered_imports' => ['imports_order' => ['class', 'function', 'const'], 'sort_algorithm' => 'alpha'],
        'trailing_comma_in_multiline' => ['elements' => ['arrays']],
    ]);
