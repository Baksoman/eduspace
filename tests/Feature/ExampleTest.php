<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_returns_successful_response(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('raka@eduspace.id');
    }

    public function test_student_can_login_and_see_database_backed_dashboard(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'raka@eduspace.id',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Tugas Rekayasa Perangkat Lunak')
            ->assertSee('60%');
    }
}
