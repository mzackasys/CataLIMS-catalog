<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogPageTest extends TestCase
{
    public function test_catalog_page_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('Every sample.', false);
    }
}