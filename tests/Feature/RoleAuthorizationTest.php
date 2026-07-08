<?php

declare(strict_types=1);

use App\Models\User;

it('mengizinkan admin mengakses dashboard admin', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();
});

it('menolak customer mengakses area admin dengan status 403', function (): void {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('mengalihkan tamu dari area admin ke halaman login', function (): void {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login'));
});

it('mengalihkan tamu dari riwayat pesanan customer ke halaman login', function (): void {
    $this->get(route('customer.orders.index'))
        ->assertRedirect(route('login'));
});