<?php

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    ->exclude('var')
    ->exclude('vendor');

return (new PhpCsFixer\Config())
    ->setRules([
        '@Symfony' => true,
        '@Symfony:risky' => true,
        'array_syntax' => ['syntax' => 'short'],
        'yoda_style' => false,
        'binary_operator_spaces' => [
            'default' => 'single_space',
        ],
    ])
    ->setRiskyAllowed(true)
    ->setFinder($finder);
