<?php

return [
    // The class that puts the text of an e-mail in the layout of the application. It extends InkTemplate or ViewTemplate.
    'template' => \Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate::class,
    'settings' => [
        'style' => [
            // Empty values keep the colors of the layout. `primary` is the color of the buttons.
            'colors' => [
                'primary' => null,
                'primary-text' => null,
                'link' => null,
            ],
            'social' => [
                // `icon` or `name`
                'display' => 'icon',
                // The folder with the icons, such as facebook.png. Empty for those of the package, from a CDN.
                'icons_url' => null,
            ],
            // Colors for the dark mode of the reader. `false` turns it off.
            'dark' => [],
        ],
        'logo' => [
            'url' => null,
            'path' => null,
            'link' => null,
            // Shown in dark mode. Without it, the logo stands on a white plate there.
            'dark' => null,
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
