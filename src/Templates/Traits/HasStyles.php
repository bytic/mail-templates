<?php

namespace Bytic\MailTemplates\Templates\Traits;

use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;

trait HasStyles
{
    protected ?array $styles = [];

    protected bool $inlineStyles = true;

    /**
     * @return array|null
     */
    public function getStyles(): ?array
    {
        if ($this->styles === null) {
            $this->styles = [];
        }
        return $this->styles;
    }

    /**
     * @param array|null $styles
     */
    public function setStyles(?array $styles): void
    {
        $this->styles = $styles;
    }

    public function addStylesheet(string $resource): self
    {
        $this->styles[] = $resource;
        return $this;
    }

    /**
     * Values of CSS variables that win over those in the stylesheets, such as ['--color-primary' => '#0a7'].
     *
     * @return array<string, string>
     */
    protected function styleVariables(): array
    {
        return [];
    }

    protected function generateStyles()
    {
        $styles = $this->getStyles();
        $css = '';
        foreach ($styles as $style) {
            $css .= file_get_contents($style);
//            $content = str_replace($style['selector'], $style['style'], $content);
        }
        foreach ($this->styleVariables() as $name => $value) {
            $css .= "\n:root { $name: $value; }";
        }
        return $this->resolveVariables($css);
    }

    /**
     * Most e-mail programs do not know the variables of CSS, so their values are written instead.
     *
     * Only for the variables of :root. One that another selector also sets depends on the element, so it stays.
     */
    private function resolveVariables(string $css): string
    {
        $values = [];
        $scoped = [];
        preg_match_all('/([^{}]+)\{([^{}]*)\}/', (string) preg_replace('#/\*.*?\*/#s', '', $css), $rules, PREG_SET_ORDER);
        foreach ($rules as [, $selector, $declarations]) {
            preg_match_all('/(?:^|;)\s*(--[\w-]+)\s*:\s*([^;]+)/', $declarations, $found, PREG_SET_ORDER);
            foreach ($found as [, $name, $value]) {
                if (':root' === trim($selector)) {
                    $values[$name] = trim($value);
                } else {
                    $scoped[$name] = true;
                }
            }
        }

        // The second part is the value to use without the variable, which can have functions in it
        $pattern = '/var\(\s*(--[\w-]+)\s*(?:,((?:[^()]|(\((?:[^()]|(?3))*\)))*))?\)/';
        // A value can have other variables. The limit is for two that have each other
        for ($i = 0; $i < 5 && str_contains($css, 'var('); ++$i) {
            $css = (string) preg_replace_callback(
                $pattern,
                static function (array $match) use ($values, $scoped): string {
                    if (isset($scoped[$match[1]])) {
                        return $match[0];
                    }

                    return $values[$match[1]] ?? (isset($match[2]) ? trim($match[2]) : $match[0]);
                },
                $css
            );
        }

        return $css;
    }

    protected function inlineStylesFor($content)
    {
        if ($this->inlineStyles !== true) {
            return $content;
        }

        return (new CssToInlineStyles())->convert($content, $this->generateStyles());
    }
}