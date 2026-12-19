<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;

uses(RefreshDatabase::class);

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('mahasiswa are redirected to their dashboard after login', function () {
    $this->seed(Database\Seeders\DatabaseSeeder::class);

    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $response = $this->withHeaders([
        'Accept' => 'text/html, application/xhtml+xml',
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
    ])->post(route('login.store'), [
        'email' => $user->email,
        'password' => '123',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('mahasiswa.dashboard', absolute: false));

    $this->flushHeaders();
    $this->withoutVite();

    $this->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('mahasiswa/dashboard'));
});

test('mahasiswa login redirects even when the request accepts JSON', function () {
    $this->seed(Database\Seeders\DatabaseSeeder::class);

    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $response = $this->withHeader('Accept', 'application/json')
        ->post(route('login.store'), [
            'email' => $user->email,
            'password' => '123',
        ]);

    $response->assertRedirect(route('mahasiswa.dashboard', absolute: false));
});

test('users without the mahasiswa role keep the default login redirect', function () {
    $user = User::create([
        'username' => 'user-login',
        'name' => 'Test User',
        'email' => 'user-login@example.com',
        'password' => 'password',
        'status_akun' => 'aktif',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $response->assertSessionHas('login.id', $user->id);
    $this->assertGuest();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});

test('users are rate limited', function () {
    $user = User::factory()->create();

    RateLimiter::increment(md5('login'.implode('|', [$user->email, '127.0.0.1'])), amount: 5);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertTooManyRequests();
});