<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/admin');

        // Tanpa JWT yang valid, /admin mengembalikan 401
        $guestAdminResponse = $this->get('/admin');
        $guestAdminResponse->assertStatus(401);

        // Dengan kredensial admin, /admin dapat diakses (200 OK)
        $this->actingAsAdmin();
        $adminResponse = $this->get('/admin');
        $adminResponse->assertStatus(200);
    }
}
