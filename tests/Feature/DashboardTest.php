<?php

use App\Models\User;

it('redirects guests from the dashboard to login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('shows the dashboard to a standard user', function () {
    $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk();
});

it('shows the dashboard to an admin', function () {
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();
    $this->actingAs($admin)->get('/dashboard')->assertOk();
});
