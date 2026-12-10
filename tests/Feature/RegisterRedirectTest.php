<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegisterRedirectTest extends TestCase
{
    public function test_registration_redirects_to_the_authentication_page(): void
    {
        $response = $this->post(route('register.store'));

        $response->assertRedirect(route('auth'));
    }

    public function test_authentication_page_is_available_after_registration(): void
    {
        $response = $this->get(route('auth'));

        $response->assertOk()->assertViewIs('auth.auth');
    }
}
