<?php

namespace Bytic\MailTemplates\Tests\Resources\Templates\Ink;

use Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate;
use Bytic\MailTemplates\Utility\SocialIcons;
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

    public function test_auto_theme(): void
    {
        foreach ([[], ['style' => ['theme' => 'auto']], ['style' => ['theme' => 'other']]] as $settings) {
            $html = $this->html($settings);
            self::assertStringContainsString('prefers-color-scheme: dark', $html);
            self::assertStringContainsString('content="light dark"', $html);
        }
        self::assertStringContainsString('#010203', $this->html(['style' => ['dark' => ['page' => '#010203']]]));
    }

    public function test_light_theme(): void
    {
        $html = $this->html(['style' => ['theme' => 'light']]);

        self::assertStringContainsString('content="light only"', $html);
        self::assertStringNotContainsString('prefers-color-scheme', $html);
        self::assertStringContainsString('max-width: 596px', $html);
    }

    public function test_dark_theme(): void
    {
        $html = $this->html(['style' => ['theme' => 'dark'], 'social' => ['https://www.youtube.com/a']]);

        self::assertStringContainsString('content="dark"', $html);
        self::assertStringNotContainsString('prefers-color-scheme', $html);
        // Inline, for mail clients that do not read the styles in the head
        self::assertMatchesRegularExpression('/<body style="[^"]*background: #121315 !important/', $html);
        self::assertMatchesRegularExpression('/<a class="button"[^>]*color: #17191c !important/', $html);
        self::assertStringContainsString('/youtube-dark.png', $html);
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

    public function test_logo_in_the_dark_theme(): void
    {
        $html = $this->html([
            'logo' => ['main' => 'https://a.test/logo.png', 'dark' => 'https://a.test/white.png'],
            'style' => ['theme' => 'dark'],
        ]);

        self::assertStringContainsString('src="https://a.test/white.png"', $html);
        self::assertStringNotContainsString('https://a.test/logo.png', $html);
    }

    public function test_social_icons(): void
    {
        $html = $this->html(['social' => [
            'facebook' => ['url' => null, 'src' => null],
            ['url' => 'https://www.youtube.com/a'],
            'https://x.com/a',
            'linkedin' => ['url' => 'https://ro.linkedin.com/a'],
            ['url' => 'https://www.instagram.com/a', 'src' => 'https://a.test/own.png'],
            ['url' => 'https://social.test/a', 'network' => 'custom'],
        ]]);

        self::assertMatchesRegularExpression('#src="https://cdn[^"]*/youtube.png"[^>]*alt="YouTube"#', $html);
        self::assertStringContainsString('/x.png"', $html);
        self::assertStringContainsString('/linkedin.png"', $html);
        self::assertStringContainsString('src="https://a.test/own.png"', $html);
        self::assertStringContainsString('>Custom</a>', $html);
        self::assertStringNotContainsString('data:image', $html);
        self::assertStringNotContainsString('facebook', $html);

        $html = $this->html(['social' => ['facebook' => ['url' => null, 'src' => null]]]);
        self::assertStringNotContainsString('class="social-links"', $html);
    }

    public function test_social_names(): void
    {
        $html = $this->html([
            'social' => ['https://www.youtube.com/a', ['url' => 'https://facebook.com/a', 'src' => 'https://a.test/f.png']],
            'style' => ['social' => ['display' => 'name']],
        ]);

        self::assertStringContainsString('>YouTube</a>', $html);
        self::assertStringContainsString('>Facebook</a>', $html);
        self::assertStringNotContainsString('.png', $html);
    }

    public function test_social_icons_of_the_application(): void
    {
        $html = $this->html([
            'social' => ['https://www.youtube.com/a'],
            'style' => ['social' => ['icons_url' => 'https://a.test/icons/']],
        ]);

        self::assertStringContainsString('src="https://a.test/icons/youtube.png"', $html);
    }

    public function test_every_network_has_its_icon(): void
    {
        $networks = (new \ReflectionClassConstant(SocialIcons::class, 'LABELS'))->getValue();
        foreach (array_keys($networks) as $network) {
            self::assertFileExists(dirname(__DIR__, 5) . "/resources/Templates/Ink/assets/images/social/$network.png");
            self::assertFileExists(dirname(__DIR__, 5) . "/resources/Templates/Ink/assets/images/social/$network-dark.png");
        }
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
