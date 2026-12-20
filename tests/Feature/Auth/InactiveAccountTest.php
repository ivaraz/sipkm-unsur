<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('inactive account login is restricted to the activation warning and can log out', function () {
    $this->withoutVite();

    $user = User::create([
        'username' => 'inactive-user',
        'name' => 'Inactive User',
        'email' => 'inactive@example.com',
        'password' => 'secure-password',
        'status_akun' => 'nonaktif',
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'secure-password',
    ])->assertRedirect(route('account.inactive', absolute: false));

    $this->assertAuthenticatedAs($user);

    $this->get(route('account.inactive'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/account-inactive'));

    $this->get('/admin/dashboard')
        ->assertRedirect(route('account.inactive', absolute: false));

    $this->post(route('logout'))->assertRedirect(route('home'));

    $this->assertGuest();
});
