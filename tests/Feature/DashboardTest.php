<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_la_dashboard_porta_alla_pagina_prenota(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // In Quest la pagina principale dopo il login è "Prenota".
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('bookings.index'));
    }
}
