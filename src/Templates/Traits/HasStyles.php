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

    protected function generateStyles()
    {
        $styles = $this->getStyles();
        $css = '';
        foreach ($styles as $style) {
            $css .= file_get_contents($style);
//            $content = str_replace($style['selector'], $style['style'], $content);
        }
        return $this->resolveVariables($css);
    }

    /**
     * Most e-mail programs do not know the variables of CSS, so their values are written instead.
     */
    private function resolveVariables(string $css): string
    {
        preg_match_all('/(--[\w-]+)\s*:\s*([^;}]+)/', $css, $found);
        $values = array_map('trim', array_combine($found[1], $found[2]));
        for ($i = 0; $i < 5 && str_contains($css, 'var('); ++$i) {
            $css = preg_replace_callback(
                '/var\(\s*(--[\w-]+)\s*\)/',
                static fn (array $match): string => $values[$match[1]] ?? $match[0],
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