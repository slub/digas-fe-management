<?php
$EM_CONF[$_EXTKEY] = [
    'title' => 'SLUB DiGA.Sax FE Management',
    'description' => 'TYPO3 extension for the DiGA.Sax frontend user management.',
    'category' => 'templates',
    'author' => 'Alexander Bigga, Felix Franz, Stephan Gonder, Jessica Hofmann, Beatrycze Volk',
    'author_email' => 'typo3@slub-dresden.de',
    'author_company' => 'Saxon State and University Library Dresden (SLUB)',
    'autoload' => [
        'psr-4' => [
            'Slub\\DigasFeManagement\\' => 'Classes/'
        ],
        'classmap' => [
            'vendor/symfony'
        ]
    ],
    'state' => 'stable',
    'internal' => '',
    'uploadfolder' => '0',
    'createDirs' => '',
    'clearCacheOnLoad' => 0,
    'version' => '5.0.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.4.99',
            'typo3' => '12.4.0-13.4.99',
            'femanager' => '8.0.0-13.99.99',
            'fe_change_pwd' => '4.0.0-5.99.99'
        ],
        'conflicts' => [
        ],
        'suggests' => [
        ],
    ]
];
