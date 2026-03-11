<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_static_pages_are_accessible(): void
    {
        $routes = [
            'public.about',
            'public.objectives',
            'public.modules',
            'public.process',
            'public.governance',
            'public.security',
            'public.help',
            'public.contact',
            'public.legal',
            'public.privacy',
        ];

        foreach ($routes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertOk();
        }
    }
}
