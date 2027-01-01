<?php

namespace Bytic\MailTemplates\Tests\Templates\Traits;

use Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate;
use Bytic\Phpqa\PHPUnit\TestCase;

class HasStylesTest extends TestCase
{
    public function test_getStyles()
    {
        $inkTemplate = new InkTemplate();
        $styles = $inkTemplate->getStyles();
        self::assertStringEndsWith(
            '/resources/Templates/Ink/assets/css/foundation-emails.css', $styles[0]);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('variables')]
    public function test_variables(string $css, string $expected)
    {
        $file = tempnam(sys_get_temp_dir(), 'css');
        file_put_contents($file, $css);
        $template = new InkTemplate();
        $template->setStyles([$file]);
        $result = (new \ReflectionMethod($template, 'generateStyles'))->invoke($template);
        unlink($file);

        self::assertStringEndsWith($expected, $result);
    }

    public static function variables(): array
    {
        return [
            'value' => [':root { --w: 5px; } a { width: var(--w); }', 'a { width: 5px; }'],
            'after a comment' => ['/* x */ :root { --w: 5px } a { width: var( --w ) }', 'a { width: 5px }'],
            'in another' => [':root { --a: 1px; --b: var(--a) red; } a { border: var(--b); }', 'a { border: 1px red; }'],
            'defined with fallback' => [':root { --f: Arial; } a { font: var(--f, x); }', 'a { font: Arial; }'],
            'fallback' => ['a { width: var(--x, calc(1px + (2px))); }', 'a { width: calc(1px + (2px)); }'],
            'fallback that is a variable' => [':root { --y: 2px; } a { width: var(--x, var(--y)); }', 'a { width: 2px; }'],
            'undefined' => ['a { width: var(--x); }', 'a { width: var(--x); }'],
            'set by another selector' => [
                ':root { --w: 5px; } .f { --w: 3px; } a { width: var(--w); }',
                'a { width: var(--w); }',
            ],
        ];
    }
}