<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_disimpan(): void
    {
        Http::fake(['*' => Http::response(['message' => ['content' => '{"jawaban":"tes"}']])]);

        $this->actingAs(User::factory()->create())
            ->postJson('/chat', ['message' => 'Berapa limit transfer?'])
            ->assertOk();

        $this->assertDatabaseCount('chat_messages', 2);
    }
}