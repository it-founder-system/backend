<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    public function test_swagger_ui_uses_the_project_title_and_dark_theme(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('IT Skill Finder API')
            ->assertSee('id="dark-mode"', false)
            ->assertSee('SwaggerUIBundle');
    }

    public function test_swagger_ui_loads_the_custom_theme_stylesheet(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('swagger-ui-custom.css');
    }
}
