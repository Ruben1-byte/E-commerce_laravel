<?php

declare(strict_types=1);

use App\Models\User;

it('mendaftarkan pengguna baru dan memaksa peran customer', function (): void {
    $response = $this->post('/register', [
        'name' => 'Pengguna Uji',
        'email' => 'ujicoba@techvault.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $this->assertAuthenticated();

    $user = User::where('email', 'ujicoba@techvault.test')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('customer');

    $response->assertRedirect(route('home'));
});

it('mengarahkan admin ke dashboard setelah login', function (): void {
    $admin = User::factory()->admin()->create();

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.dashboard'));
});

it('mengarahkan customer ke beranda setelah login', function (): void {
    $customer = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $customer->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('home'));
});

it('menolak login dengan kata sandi salah', function (): void {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'salah-total',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('memungkinkan pengguna logout', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('home'));
});