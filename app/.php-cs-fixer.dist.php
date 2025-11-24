<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in(__DIR__)
    ->exclude([
        'var',
        'vendor',
        'node_modules',
        'public/build',
    ])
    ->name('*.php')
;

return (new Config())
    ->setRiskyAllowed(true)
    ->setRules([
        // Base Symfony
        '@Symfony' => true,
        '@Symfony:risky' => true,

        // PHP 8.3 compatibility
        '@PHP83Migration' => true,
        '@PHPUnit100Migration:risky' => true,

        // Modern PHP code
        'declare_strict_types' => true,
        'strict_param' => true,
        'no_null_property_initialization' => true,
        'fully_qualified_strict_types' => true,

        // Symfony 7 style
        'phpdoc_to_comment' => false,
        'phpdoc_types_order' => true,
        'phpdoc_align' => ['align' => 'vertical'],
        'ordered_imports' => [
            'sort_algorithm' => 'alpha',
            'imports_order' => ['class', 'function', 'const'],
        ],

        // Modern syntax
        'modernize_strpos' => true,
        'modernize_types_casting' => true,
        'native_function_invocation' => [
            'include' => ['@internal'],
        ],

        // Code cleanliness
        'no_unused_imports' => true,
        'no_superfluous_phpdoc_tags' => true,
        'no_useless_return' => true,
        'no_unneeded_final_method' => true,
    ])
    ->setFinder($finder)
    ->setUsingCache(true)
    ->setCacheFile(__DIR__.'/.php-cs-fixer.cache')
;
