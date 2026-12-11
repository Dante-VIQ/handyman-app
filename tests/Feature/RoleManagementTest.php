<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    foreach (['user', 'master', 'engineer'] as $name) {
        Role::findOrCreate($name, 'web');
    }
});

function userWithRole(string $role): User
{
    $user = User::factory()->create();
    $user->syncRoles([$role]);

    return $user;
}

test('registering an email never grants an elevated role', function () {
    config(['roles.master_emails' => ['owner@example.com']]);

    $user = User::factory()->create(['email' => 'owner@example.com']);

    expect($user->hasAnyRole(['master', 'engineer']))->toBeFalse();
    expect($user->hasRole('user'))->toBeTrue();
});

test('a master cannot grant master or engineer', function () {
    $master = userWithRole('master');
    $target = userWithRole('user');

    foreach (['master', 'engineer'] as $role) {
        $this->actingAs($master)
            ->post(route('admin.roles.update', $target), ['role' => $role])
            ->assertSessionHasErrors('role');
    }

    expect($target->fresh()->hasRole('user'))->toBeTrue();
});

test('role names outside the allow-list are rejected', function () {
    $master = userWithRole('master');
    $target = userWithRole('user');

    $this->actingAs($master)
        ->post(route('admin.roles.update', $target), ['role' => 'does-not-exist'])
        ->assertSessionHasErrors('role');
});

test('nobody can change their own role', function () {
    $master = userWithRole('master');

    $this->actingAs($master)
        ->post(route('admin.roles.update', $master), ['role' => 'user'])
        ->assertForbidden();
});

test('an engineer can promote a user to master', function () {
    $engineer = userWithRole('engineer');
    $target = userWithRole('user');

    $this->actingAs($engineer)
        ->post(route('admin.roles.update', $target), ['role' => 'master'])
        ->assertRedirect();

    expect($target->fresh()->hasRole('master'))->toBeTrue();
});

test('plain users cannot reach role management', function () {
    $user = userWithRole('user');

    $this->actingAs($user)->get(route('admin.user.roles.index'))->assertForbidden();
});

test('unverified emails are blocked from the admin area', function () {
    $master = userWithRole('master');
    $master->forceFill(['email_verified_at' => null])->save();

    $this->actingAs($master)->get(route('admin.user.roles.index'))->assertRedirect(route('verification.notice'));
});
