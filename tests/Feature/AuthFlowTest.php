<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    public function test_admin_can_log_in(): void
    {
        $response = $this->post(route('login.submit'), [
            'email' => 'admin@happycoffee.com',
            'password' => 'password123',
        ]);

        $response
            ->assertRedirect(route('shop.orders'))
            ->assertSessionHas('is_admin', true);
    }

    public function test_admin_can_log_out_and_clear_the_session(): void
    {
        $response = $this->withSession([
            'is_admin' => true,
            'admin_email' => 'admin@happycoffee.com',
        ])->post(route('logout'));

        $response->assertRedirect(route('shop.index'));
        $response->assertSessionMissing('is_admin');
        $response->assertSessionMissing('admin_email');
    }
}
