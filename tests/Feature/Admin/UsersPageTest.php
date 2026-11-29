<?php

use App\Enums\Role;
use App\Models\Organization;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    config(['app.super_admin_emails' => ['boss@example.com']]);

    // Mixed case on purpose: the match is case-insensitive.
    $this->admin = User::factory()->create(['email' => 'Boss@Example.com', 'name' => 'Boss']);
});

test('guests are sent to login', function () {
    $this->get(route('admin.users'))->assertRedirect(route('login'));
});

test('ordinary users are forbidden', function () {
    $user = User::factory()->create();
    Organization::factory()->withMember($user)->create();

    $this->actingAs($user)->get(route('admin.users'))->assertForbidden();

    Livewire::actingAs($user)->test('pages::admin.users')->assertForbidden();
});

test('a listed address that is not verified is not a super admin', function () {
    $this->admin->forceFill(['email_verified_at' => null])->save();

    expect($this->admin->fresh()->isSuperAdmin())->toBeFalse();

    Livewire::actingAs($this->admin->fresh())->test('pages::admin.users')->assertForbidden();
});

test('a super admin sees users from every organization', function () {
    $alice = User::factory()->create(['name' => 'Alice Owner', 'email' => 'alice@acme.test']);
    $bob = User::factory()->create(['name' => 'Bob Viewer', 'email' => 'bob@globex.test']);
    $loner = User::factory()->unverified()->create(['name' => 'Lone Wolf', 'email' => 'lone@nowhere.test']);

    Organization::factory()->withMember($alice)->create(['name' => 'Acme Inc']);
    onPaidPlan(Organization::factory()->withMember($bob, Role::Viewer)->create(['name' => 'Globex']), 'growth');

    $this->actingAs($this->admin)->get(route('admin.users'))
        ->assertOk()
        ->assertSee('alice@acme.test')
        ->assertSee('Acme Inc')
        ->assertSee('bob@globex.test')
        ->assertSee('Globex')
        ->assertSee('Viewer')
        ->assertSee('lone@nowhere.test')
        ->assertSee('Unverified');

    expect(Livewire::actingAs($this->admin)->test('pages::admin.users')->get('users')->total())->toBe(4);
});

test('search narrows the list', function () {
    User::factory()->create(['name' => 'Alice Owner', 'email' => 'alice@acme.test']);
    User::factory()->create(['name' => 'Bob Viewer', 'email' => 'bob@globex.test']);

    Livewire::actingAs($this->admin)->test('pages::admin.users')
        ->set('search', 'globex')
        ->assertSee('bob@globex.test')
        ->assertDontSee('alice@acme.test');
});

test('demo users are hidden until the toggle is turned off', function () {
    User::factory()->create(['email' => 'demo+abc@demo.seattrim.invalid']);

    Livewire::actingAs($this->admin)->test('pages::admin.users')
        ->assertDontSee('demo+abc@demo.seattrim.invalid')
        ->set('hideDemo', false)
        ->assertSee('demo+abc@demo.seattrim.invalid');
});

test('the sidebar shows the admin group only to super admins', function () {
    $user = User::factory()->create();

    // A page on the app layout that needs no organization.
    $this->actingAs($user)->get(route('appearance.edit'))->assertOk()->assertDontSee('data-test="admin-nav"', false);
    $this->actingAs($this->admin)->get(route('appearance.edit'))->assertOk()->assertSee('data-test="admin-nav"', false);
});
