<?php

return [
    // The class that puts the text of an e-mail in the layout of the application. It extends InkTemplate or ViewTemplate.
    'template' => \Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate::class,
    'settings' => [
        'style' => [
            'body' => [
                'style' => [
                    'background-color' => '#f6f7f7',
                ]
            ],
        ],
        'logo' => [
            'url' => null,
            'path' => null,
            'link' => null,
        ],
        'social' => [
            'facebook' => [
                'url' => null,
                'src' => null,
            ],
            'twitter' => [
                'url' => null,
                'src' => null,
            ],
            'instagram' => [
                'url' => null,
                'src' => null,
            ],
        ],
    ]
];