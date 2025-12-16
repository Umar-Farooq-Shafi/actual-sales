<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{

    public function test_should_return_ok()
    {
        $response = $this->get('/jobs');

        $response->assertStatus(200);
    }

    public function test_validate_json_data()
    {
        $response = $this->get('/jobs');

        $response->assertJson([
            'data' => [],
            'links' => [],
            'meta' => [],
            'http_status' => 200,
            'success' => true
        ]);
    }
}
