<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_homepage_is_displayed(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }
}
