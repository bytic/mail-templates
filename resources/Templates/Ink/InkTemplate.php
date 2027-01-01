<?php

namespace Bytic\MailTemplates\Resources\Templates\Ink;

use Bytic\MailTemplates\Configuration\Configuration;
use Nip\Utility\Arr;
use Pinky;
use Bytic\MailTemplates\Templates\ViewTemplate;

class InkTemplate extends ViewTemplate
{
    public const TEMPLATE_NAME = 'Ink';

    public function __construct()
    {
        parent::__construct();
        $this->addStylesheet($this->assetPath('/assets/css/foundation-emails.css'));
        $this->addStylesheet($this->assetPath('/assets/css/foundation-custom.css'));
        if ($this->getBasePath() !== __DIR__) {
            // A class of the application that extends this one needs only the views that it changes
            $this->addPath(__DIR__ . '/views', '');
            $this->addPath(__DIR__ . '/views', static::MAIN_NAMESPACE);
        }
    }

    public function renderContent()
    {
        $body = parent::renderContent();
        return false === ($html = Pinky\transformString($body)->saveHTML()) ? '' : $html;
    }

    protected function generateConfigurationData()
    {
        $data = parent::generateConfigurationData();
        $dataDefault = require __DIR__ . '/config/default.php';
        return array_replace_recursive($dataDefault, $data);
    }

    /**
     * The colors in `style.colors` of the settings: `primary` becomes `--color-primary`.
     */
    protected function styleVariables(): array
    {
        $variables = [];
        foreach ((array) $this->configuration()->get('style.colors', []) as $name => $color) {
            if (is_string($color) && $color !== '') {
                $variables['--color-' . $name] = $color;
            }
        }
        return $variables;
    }

    /**
     * A class of the application that extends this one, without views of its own, has those of this package.
     */
    protected function generateBasePath()
    {
        $path = parent::generateBasePath();
        return is_dir($path . '/views') ? $path : __DIR__;
    }

    private function assetPath(string $path): string
    {
        $own = $this->getAbsolutePath($path);
        return is_file($own) ? $own : __DIR__ . $path;
    }
}
