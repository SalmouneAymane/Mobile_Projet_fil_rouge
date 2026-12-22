<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_world_page_loads_successfully(): void
    {
        $response = $this->get('/hello');

        $response
            ->assertStatus(200)
            ->assertSee('Blog des Lauréats — Hello World')
            ->assertSee('Laravel ' . app()->version())
            ->assertSee('PHP ' . PHP_VERSION);
    }
}
