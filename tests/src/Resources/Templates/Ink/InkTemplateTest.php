<?php

namespace Bytic\MailTemplates\Tests\Resources\Templates\Ink;

use Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate;
use Bytic\MailTemplates\Tests\Fixtures\templates\ShopTemplate;

class InkTemplateTest extends \Bytic\MailTemplates\Tests\Resources\Templates\AbstractResourceTestCase
{
    public function test_colors_of_the_settings(): void
    {
        $html = $this->html(['style' => ['colors' => ['primary' => '#0a7d5a', 'link' => '']]]);

        self::assertMatchesRegularExpression('/<a class="button"[^>]*background-color: #0a7d5a/', $html);
        self::assertStringNotContainsString('var(--', $html);
        // The color of the application stays in dark mode
        self::assertDoesNotMatchRegularExpression('/table\.button table td a \{\s*background:/', $html);
    }

    public function test_style_settings_win_over_the_defaults(): void
    {
        $html = $this->html(['style' => ['page' => ['style' => ['background-color' => '#fafafa']]]]);

        self::assertMatchesRegularExpression('/<body style="[^"]*background-color: #fafafa/', $html);
    }

    public function test_dark_mode(): void
    {
        self::assertStringContainsString('prefers-color-scheme: dark', $this->html());
        self::assertStringContainsString('#010203', $this->html(['style' => ['dark' => ['page' => '#010203']]]));

        $html = $this->html(['style' => ['dark' => false]]);
        self::assertStringNotContainsString('color-scheme', $html);
        self::assertStringContainsString('max-width: 596px', $html);
    }

    public function test_logo_in_dark_mode(): void
    {
        $html = $this->html(['logo' => 'https://a.test/logo.png', 'brand' => ['name' => 'Ana & Co']]);
        self::assertStringContainsString('class="logo logo-plate"', $html);
        self::assertStringContainsString('alt="Ana &amp; Co"', $html);

        $html = $this->html(['logo' => ['main' => 'https://a.test/logo.png', 'dark' => 'https://a.test/white.png']]);
        self::assertStringContainsString('class="logo logo-light"', $html);
        self::assertStringContainsString('https://a.test/white.png', $html);
        self::assertStringNotContainsString('class="logo logo-plate"', $html);
    }

    public function test_social_links(): void
    {
        $html = $this->html(['social' => [
            'facebook' => ['url' => null, 'src' => null],
            ['url' => 'https://www.youtube.com/a'],
            ['url' => 'https://www.instagram.com/a', 'src' => 'https://a.test/instagram.png'],
            ['url' => 'https://www.linkedin.com/a', 'src' => 'https://a.test/linkedin.png'],
            ['url' => 'https://social.test/a', 'network' => 'custom', 'src' => 'https://a.test/custom.png'],
        ]]);

        self::assertStringContainsString('>YouTube</a>', $html);
        self::assertMatchesRegularExpression('#<img[^>]*src="https://a.test/linkedin.png"[^>]*alt="LinkedIn"#', $html);
        self::assertStringContainsString('src="https://a.test/custom.png"', $html);
        self::assertStringContainsString('src="https://a.test/instagram.png"', $html);
        self::assertStringNotContainsString('data:image', $html);
        self::assertStringNotContainsString('Facebook', $html);

        $html = $this->html(['social' => ['facebook' => ['url' => null, 'src' => null]]]);
        self::assertStringNotContainsString('class="social-links"', $html);
    }

    public function test_class_of_an_application_with_one_view(): void
    {
        $html = $this->html([], new ShopTemplate());

        self::assertStringContainsString('Footer of the shop', $html);
        self::assertStringNotContainsString('class="footer"', $html);
        self::assertMatchesRegularExpression('/<a class="button"[^>]*border-radius/', $html);
    }

    public function test_column_sizes_on_a_phone(): void
    {
        self::assertStringContainsString('th.small-6, table.container td.small-6 { width: 50% !important; }', $this->html());
    }

    private function html(array $settings = [], ?InkTemplate $template = null): string
    {
        $template ??= new InkTemplate();
        $template->configuration()->merge($settings);

        return $template->with('content', '<p><a class="button" href="https://a.test">Go</a></p>')->render();
    }
}
