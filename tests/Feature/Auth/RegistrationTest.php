<?php

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
    $this->seed(RoleSeeder::class);
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertRedirect(route('login', absolute: false));
    $response->assertSessionHas('status', 'Akun berhasil dibuat. Silakan login.');

    $user = User::query()->where('email', 'test@example.com')->firstOrFail();
    expect($user->username)->toBe('test')
        ->and($user->status_akun)->toBe('nonaktif')
        ->and($user->hasRole('mahasiswa'))->toBeTrue();
});

test('registration generates a unique username when email names overlap', function () {
    $this->post(route('register.store'), [
        'name' => 'First User',
        'email' => 'student@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('login', absolute: false));
    $this->assertGuest();

    $this->post(route('register.store'), [
        'name' => 'Second User',
        'email' => 'student@another.example',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('login', absolute: false));

    expect(User::query()->where('email', 'student@example.com')->value('username'))
        ->toBe('student')
        ->and(User::query()->where('email', 'student@another.example')->value('username'))
        ->toBe('student_1');
});
