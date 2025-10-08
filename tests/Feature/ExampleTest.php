<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_application_health_endpoint(): void
    {
        $response = $this->get('/up');
        $response->assertStatus(200);
    }
}
