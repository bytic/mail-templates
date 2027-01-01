<?php

namespace Bytic\MailTemplates\Tests;

use Bytic\MailTemplates\MailTemplatesManager;
use Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate;
use Bytic\MailTemplates\Utility\PackageConfig;
use Nip\Config\Config;
use Nip\Container\Container;
use PHPUnit\Framework\TestCase;

class MailTemplatesManagerTest extends TestCase
{
    private ?Container $previous = null;

    protected function setUp(): void
    {
        $this->previous = Container::getInstance();
        $this->useContainer(new Container());
    }

    protected function tearDown(): void
    {
        $this->useContainer($this->previous ?? new Container());
    }

    public function testDefaultTemplateHasTheNameOfTheApplication(): void
    {
        $this->configure(['app' => ['name' => 'Ana & Co', 'url' => 'https://ana.test']]);
        $template = MailTemplatesManager::template();

        self::assertInstanceOf(InkTemplate::class, $template);
        self::assertSame('https://ana.test', $template->configuration()->getBrandUrl());
        $html = $template->with('content', '<p>Hello</p>')->render();
        self::assertStringContainsString('Ana &amp; Co', $html);
        self::assertStringNotContainsString('src=""', $html);
        self::assertStringNotContainsString('var(--', $html);
    }

    public function testBrandOfTheSettingsWins(): void
    {
        $this->configure(['app' => ['name' => 'App'], 'mail-templates' => ['settings' => ['brand' => ['name' => 'Shop']]]]);

        self::assertSame('Shop', MailTemplatesManager::template()->configuration()->getBrandName());
    }

    public function testTemplateOfTheApplication(): void
    {
        $template = new class extends InkTemplate {
        };
        $this->configure(['mail-templates' => ['template' => $template::class]]);

        self::assertInstanceOf($template::class, MailTemplatesManager::template());
    }

    public function testWrongTemplate(): void
    {
        $this->configure(['mail-templates' => ['template' => \stdClass::class]]);

        $this->expectException(\InvalidArgumentException::class);
        MailTemplatesManager::template();
    }

    public function testNameInsteadOfAnEmptyLogo(): void
    {
        $this->configure([
            'app' => ['name' => 'Acme <EU>'],
            'mail-templates' => ['settings' => ['logo' => '', 'social' => ['facebook' => ['url' => 'https://facebook.com/acme']]]],
        ]);
        $html = MailTemplatesManager::template()->with('content', '<p>Hi</p>')->render();

        self::assertSame(2, substr_count($html, 'Acme &lt;EU&gt;'));
        self::assertStringNotContainsString('class="logo"', $html);
        self::assertStringContainsString('https://facebook.com/acme', $html);
    }

    private function configure(array $values): void
    {
        Container::getInstance()->set('config', new Config($values));
    }

    private function useContainer(Container $container): void
    {
        Container::setInstance($container);
        \Nip\Container\Utility\Container::container(true);
        (new \ReflectionProperty(PackageConfig::class, 'cache'))->setValue(PackageConfig::instance(), []);
    }
}
