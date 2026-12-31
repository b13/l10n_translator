<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'L10n Translator',
    'description' => 'Translate and change labels of TYPO3 extensions in a backend module, and keep the files in var/labels complete with CLI commands.',
    'category' => 'module',
    'author' => 'Achim Fritz, Daniel Goerz, Michael Giek',
    'author_email' => 'af@b13.com',
    'author_company' => 'b13 GmbH',
    'state' => 'stable',
    'internal' => '',
    'uploadfolder' => '0',
    'createDirs' => '',
    'clearCacheOnLoad' => 0,
    'version' => '6.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '14.0.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
