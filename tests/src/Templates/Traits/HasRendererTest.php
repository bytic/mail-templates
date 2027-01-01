<?php

namespace Bytic\MailTemplates\Tests\Templates\Traits;

use Bytic\MailTemplates\Tests\Templates\AbstractTemplateTestCase;

class HasRendererTest extends AbstractTemplateTestCase
{
    public function test_render_boilerplate()
    {
        $this->test_render_template(
            [
                'content' => '/content/boilerplate',
                'person' => 'John',

            ],
            'content_boilerplate'
        );
    }

    public function test_render_content()
    {
        $this->test_render_template(
            [
                'content' => 'TestContentBasic',
                'person' => 'John'
            ],
            'content_string');
    }
}