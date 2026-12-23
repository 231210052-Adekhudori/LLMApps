<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonaValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_parameter_di_luar_batas_ditolak(): void
    {
        $response = $this->actingAs(User::factory()->create())->postJson('/personas', [
            'name' => 'Asisten Payroll',
            'system_prompt' => 'Kamu asisten payroll.',
            'temperature' => 2.5,
            'top_p' => 1.2,
            'num_ctx' => 4096,
        ]);

        dump($response->json());

        $response->assertStatus(422)->assertJsonValidationErrors(['temperature', 'top_p']);
    }
}