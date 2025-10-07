<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase; // This is Laravel's TestCase, not PHPUnit's

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_example()
    {
        $response = $this->get('/'); // This will work now
        $response->assertStatus(302);
    }
}