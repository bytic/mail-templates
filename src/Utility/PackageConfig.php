<?php

namespace Bytic\MailTemplates\Utility;

use Bytic\MailTemplates\MailTemplatesProvider;
use Nip\Utility\Traits\SingletonTrait;

/**
 * Class PackageConfig
 * @package ByTIC\MailTemplate\Utility
 */
class PackageConfig extends \ByTIC\PackageBase\Utility\PackageConfig
{
    use SingletonTrait;
    protected $name = MailTemplatesProvider::NAME;

    /**
     * @return string|null The class of the template for the e-mails of the application
     */
    public static function template(): ?string
    {
        return static::instance()->get('template') ?: null;
    }

    /**
     * @return array{name?: string, url?: string}
     */
    public static function application(): array
    {
        if (!function_exists('config') || !function_exists('app') || !app()->has('config')) {
            return [];
        }

        return ['name' => config('app.name'), 'url' => config('app.url')];
    }

    public static function settings(): array
    {
        $settings = static::instance()->get('settings');
        return $settings instanceof \Nip\Config\Config ? $settings->toArray() : (array) $settings;
    }
}
