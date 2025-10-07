<?php

use App\Models\User;

test('Create user that will pass validation', function () {
    // arrange
    $data = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password',
        'role' => 'admin',
    ];

    // act
    $user = User::create($data);

    //assert
    expect($user->name)->toBe($data['name']);
    expect($user->email)->toBe($data['email']);
    expect($user->role)->toBe($data['role']);
});


test('Create user that will fail validation', function () {
    // arrange
    $data = [
        'name' => '',
        'email' => 'john@example.com'
    ];
    // act
    try {
        $user = User::create($data);
        $failed = false;
    } catch (\Illuminate\Database\QueryException $e) {
        $failed = true;
    }

    //assert
    expect($failed)->toBeTrue();
    expect(User::where('email', 'john@example.com')->exists())->toBeFalse();
});