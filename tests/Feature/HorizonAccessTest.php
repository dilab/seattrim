<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('only HORIZON_ADMIN_EMAILS users pass the viewHorizon gate', function () {
    config(['horizon.admin_emails' => ['admin@example.com']]);

    $admin = User::factory()->make(['email' => 'Admin@Example.com']);
    $other = User::factory()->make(['email' => 'other@example.com']);

    expect(Gate::forUser($admin)->allows('viewHorizon'))->toBeTrue()
        ->and(Gate::forUser($other)->allows('viewHorizon'))->toBeFalse()
        ->and(Gate::forUser(null)->allows('viewHorizon'))->toBeFalse();
});
