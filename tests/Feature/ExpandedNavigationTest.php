<?php

use App\Models\User;

it('shows the expanded clinic modules to super admins', function () {
    $user = User::factory()->create(['is_super_admin' => true]);

    $this->actingAs($user)
        ->get(route('dashboardController.main'))
        ->assertSuccessful()
        ->assertSee(route('prescriptions.index'), false)
        ->assertSee(route('medical-orders.index'), false)
        ->assertSee(route('pharmacy.index'), false)
        ->assertSee(route('insurance.index'), false)
        ->assertSee(route('reports.index'), false)
        ->assertSee(route('audit-logs.index'), false);
});

it('opens the expanded clinic module pages', function (string $route) {
    $user = User::factory()->create(['is_super_admin' => true]);

    $this->actingAs($user)
        ->get(route($route))
        ->assertSuccessful();
})->with([
    'prescriptions.index',
    'medical-orders.index',
    'pharmacy.index',
    'insurance.index',
    'reports.index',
    'audit-logs.index',
]);
