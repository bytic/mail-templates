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
        'style' => ['colors' => ['primary' => '#0a7d5a', 'link' => '#0a7d5a']],
    ],
];
```

- **Colors**: `primary` and `primary-text` for the buttons, `link`, `text`, `muted`, `border` and `surface` in
  `style.colors`.
- **Theme**: `'theme' => 'auto'` in `style`, the default, is light or dark as the reader has it. `light` and `dark` are the
  same for everybody. `style.dark` holds other colors for the dark theme (also `page`). Use `light` if your texts have
  colors of their own. Gmail does not tell the e-mail which mode the reader has, and in dark mode it may change the colors
  of any e-mail itself.
- **Logo in the dark theme**: `'logo' => ['main' => '…/logo.png', 'dark' => '…/logo-white.png']`. With one logo only, it
  stands on a white plate.
- **Social links** are icons. `'social' => ['display' => 'name']` in `style` shows their names instead. The icons are PNG
  files on the jsDelivr CDN, because Gmail and Outlook do not show SVG images. To serve them yourself, copy
  `resources/Templates/Ink/assets/images/social` to a public folder and give its address in `style.social.icons_url`.
  One link can have its own icon: `'facebook' => ['url' => '…', 'src' => '…/facebook.png']`. There are icons for
  Facebook, GitHub, Instagram, LinkedIn, TikTok, Twitter, WhatsApp, X and YouTube; other networks show their name.

## The text

Plain HTML is enough. These have a look of their own:

```html
<h1>Your order is on its way</h1>
<p>Hello Ana,</p>
<table class="details">
    <tr><td>Order</td><td>1042</td></tr>
    <tr><td>Total</td><td>120 RON</td></tr>
</table>
<p><a class="button" href="https://shop.example.com/orders/1042">See the order</a></p>
```

The tags of [Inky](https://get.foundation/emails/docs/inky.html) work too: `<button href="…">` makes a button that also
keeps its shape in Outlook for Windows, and `<callout class="success">` a colored box.

## A layout of your own

Write a class that extends `InkTemplate`, with a folder `views` next to it for the views that you change, or `ViewTemplate` for views of your own, and name it in the configuration:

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
