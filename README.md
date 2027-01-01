# mail-templates

The layout of the e-mails of an application: a header with its logo or name, the text, and a footer with its links.

```sh
composer require bytic/mail-templates
```

```php
use Bytic\MailTemplates\MailTemplatesManager;

$html = MailTemplatesManager::template()
    ->with('content', '<p>Hello Ana</p>')
    ->render();
```

[bytic/notifier-builder](https://github.com/bytic/notifier-builder) uses it for all its e-mails.

## Settings

In `config/mail-templates.php` of the application. Without them, the e-mails have the name and the address in
`config/app.php`.

```php
return [
    'settings' => [
        'brand' => ['name' => 'Shop', 'url' => 'https://shop.example.com'],
        'logo' => 'https://shop.example.com/logo.png',
        'social' => ['facebook' => ['url' => 'https://facebook.com/shop']],
    ],
];
```

## A layout of your own

Write a class that extends `InkTemplate`, or `ViewTemplate` for views of your own, and name it in the configuration:

```php
'template' => App\Mail\ShopTemplate::class,
```

#### Inspirations
* https://github.com/sandstorm/TemplateMailer
* https://github.com/murat/mail-template
* https://github.com/yiimaker/yii2-email-templates
* https://github.com/Snowfire/Beautymail
* https://github.com/K-cermak/Enplated-Email

#### Css Inliner tools
* https://github.com/tijsverkoyen/CssToInlineStyles

#### Inky Inspiration
* https://github.com/twigphp/inky-extra
* https://github.com/Dreamvention/inky-premailer
* https://github.com/petecoop/laravel-inky
* https://github.com/spatie/laravel-database-mail-templates
* https://github.com/lekoala/silverstripe-foundation-emails
