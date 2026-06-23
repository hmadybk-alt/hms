<?php

use App\Models\User;

test('example', function () {
    $response = $this->actingAs(User::factory()->create(['is_super_admin' => true]))->get('/');

    $response->assertSuccessful();
});
