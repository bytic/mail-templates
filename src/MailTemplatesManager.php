<?php

namespace Bytic\MailTemplates;

use Bytic\MailTemplates\Resources\Templates\Ink\InkTemplate;
use Bytic\MailTemplates\Templates\AbstractTemplate;
use Bytic\MailTemplates\Utility\PackageConfig;

class MailTemplatesManager
{
    /**
     * A new e-mail with the template of the application: the key "template" of config/mail-templates.php.
     */
    public static function template(): AbstractTemplate
    {
        $class = PackageConfig::template() ?? InkTemplate::class;
        if (!is_subclass_of($class, AbstractTemplate::class)) {
            throw new \InvalidArgumentException(sprintf('The template "%s" of config/mail-templates.php must extend %s.', $class, AbstractTemplate::class));
        }

        return new $class();
    }
}
