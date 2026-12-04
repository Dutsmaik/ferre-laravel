<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_renders_welcome_for_unauthenticated_user(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FERREPINTURAS');
    }

    public function test_login_screen_renders_successfully(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('FerrePinturas Yogurt');
    }
}
