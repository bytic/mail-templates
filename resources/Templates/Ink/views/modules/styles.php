<?php

/**
 * Styles that a mail client reads itself: they can not be inline.
 *
 * @var \Bytic\MailTemplates\Configuration\Configuration $configuration
 */
$configuration = $this->configuration;
$dark = $configuration->get('style.dark', []);
$colors = array_merge(
    [
        'page' => '#121315',
        'text' => '#f4f4f5',
        'muted' => '#a5a8ae',
        'border' => '#2e3034',
        'surface' => '#1f2124',
        'link' => '#7fb0ff',
    ],
    // The primary color of the application is its own, the default one is too dark for a dark page
    $configuration->get('style.colors.primary') ? [] : ['primary' => '#ffffff', 'primary-text' => '#17191c'],
    is_array($dark) ? $dark : []
);
?>
<style>
    @media only screen and (max-width: 596px) {
        table.container th.columns,
        table.container td.columns {
            display: inline-block !important;
            width: 100% !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }

<?php for ($size = 1; $size < 12; ++$size) : ?>
        table.container th.small-<?= $size; ?>, table.container td.small-<?= $size; ?> { width: <?= round($size / 12 * 100, 4); ?>% !important; }
<?php endfor; ?>

        table.container .columns .columns {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .footer-line {
            margin-left: 20px !important;
            margin-right: 20px !important;
        }

        h1 {
            font-size: 28px !important;
        }

        table.container img {
            max-width: 100% !important;
        }
    }
</style>
<?php if (false !== $dark) : ?>
<meta name="color-scheme" content="light dark"/>
<meta name="supported-color-schemes" content="light dark"/>
<style>
    @media (prefers-color-scheme: dark) {
        body,
        .header, .header .container,
        .content, .content .container,
        .footer, .footer .container {
            background: <?= $colors['page']; ?> !important;
        }

        body, h1, h2, h3, h4, h5, h6, p, td, th, li {
            color: <?= $colors['text']; ?> !important;
        }

        a {
            color: <?= $colors['link']; ?> !important;
        }

        small, blockquote, blockquote p,
        table.details td:first-child, table.details th:first-child,
        .footer p, .footer div, .footer a, .footer .brand-name {
            color: <?= $colors['muted']; ?> !important;
        }

        hr, blockquote, .footer-line, table.hr th, table.h-line th {
            border-color: <?= $colors['border']; ?> !important;
        }

        table.details, th.callout-inner {
            background: <?= $colors['surface']; ?> !important;
        }
<?php if (isset($colors['primary'])) : ?>

        a.button, table.button table td, table.button table td a {
            background: <?= $colors['primary']; ?> !important;
        }
<?php endif; ?>
<?php if (isset($colors['primary-text'])) : ?>

        a.button, table.button table td a {
            color: <?= $colors['primary-text']; ?> !important;
        }
<?php else : ?>

        a.button, table.button table td a {
            color: <?= $configuration->get('style.colors.primary-text') ?: '#ffffff'; ?> !important;
        }
<?php endif; ?>

        .social-icon img {
            filter: invert(1) !important;
        }

        .logo-light {
            display: none !important;
        }

        .logo-dark {
            display: block !important;
            max-height: 48px !important;
        }

        .logo-plate {
            padding: 8px 12px !important;
            border-radius: 8px !important;
            background: #ffffff !important;
        }
    }
</style>
<?php endif; ?>
