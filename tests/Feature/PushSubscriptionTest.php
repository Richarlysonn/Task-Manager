<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PushSubscriptionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_manage_push_subscriptions(): void
    {
        $this->postJson(route('push-subscriptions.store'), [])
            ->assertUnauthorized();

        $this->deleteJson(route('push-subscriptions.destroy'), [])
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_store_and_remove_a_push_subscription(): void
    {
        $user = User::factory()->create();
        $endpoint = 'https://push.example.test/subscription/'.uniqid();

        $this->actingAs($user)
            ->postJson(route('push-subscriptions.store'), [
                'endpoint' => $endpoint,
                'keys' => [
                    'p256dh' => 'test-p256dh-key',
                    'auth' => 'test-auth-token',
                ],
                'contentEncoding' => 'aes128gcm',
            ])
            ->assertOk()
            ->assertJson(['subscribed' => true]);

        $this->assertDatabaseHas('push_subscriptions', [
            'subscribable_type' => User::class,
            'subscribable_id' => $user->id,
            'endpoint' => $endpoint,
        ]);

        $this->actingAs($user)
            ->deleteJson(route('push-subscriptions.destroy'), ['endpoint' => $endpoint])
            ->assertOk()
            ->assertJson(['subscribed' => false]);

        $this->assertDatabaseMissing('push_subscriptions', ['endpoint' => $endpoint]);
    }

    public function test_store_requires_a_valid_subscription_payload(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('push-subscriptions.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['endpoint', 'keys.p256dh', 'keys.auth']);
    }

    public function test_user_cannot_delete_another_users_push_subscription(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $endpoint = 'https://push.example.test/subscription/'.uniqid();

        $owner->updatePushSubscription($endpoint, 'test-p256dh-key', 'test-auth-token', 'aes128gcm');

        $this->actingAs($otherUser)
            ->deleteJson(route('push-subscriptions.destroy'), ['endpoint' => $endpoint])
            ->assertOk();

        $this->assertDatabaseHas('push_subscriptions', ['endpoint' => $endpoint]);
    }
}
