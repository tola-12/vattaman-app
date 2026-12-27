<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Services\VattamanAiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class AiChatFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_ai_chat(): void
    {
        $response = $this->postJson(route('ai.chat'), [
            'message' => 'Hello',
        ]);

        $response->assertUnauthorized();
    }

    public function test_ai_chat_validates_message(): void
    {
        $this->seed();
        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $user = User::factory()->create(['role_id' => $staffRole->id]);

        $response = $this->actingAs($user)->postJson(route('ai.chat'), [
            'message' => '',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('message');
    }

    public function test_authenticated_user_receives_ai_reply(): void
    {
        $this->seed();
        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $user = User::factory()->create(['role_id' => $staffRole->id]);

        $this->mock(VattamanAiService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('ask')->once()->andReturn('Mocked AI reply');
        });

        $response = $this->actingAs($user)->postJson(route('ai.chat'), [
            'message' => 'How is my attendance today?',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'reply' => 'Mocked AI reply',
        ]);
    }
}
