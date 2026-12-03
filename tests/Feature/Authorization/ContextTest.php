<?php

namespace Tests\Feature\Authorization;

use App\Models\Document;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContextTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-03 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_deleting_a_sensitive_document_requires_a_step_up(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        // Aisha is admin with clearance 5 in Engineering, yet delete on a
        // Confidential document still needs a fresh step-up.
        $this->actingAs($aisha)->delete('/documents/4')->assertForbidden();

        $this->actingAs($aisha)->post('/step-up', ['password' => 'password'])->assertRedirect();

        $this->actingAs($aisha)->delete('/documents/4')->assertRedirect('/documents');
        $this->assertDatabaseMissing('documents', ['id' => 4]);
    }

    public function test_sensitive_actions_are_blocked_outside_business_hours(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        Carbon::setTestNow('2026-12-03 23:00:00');

        $this->actingAs($aisha)
            ->withSession(['stepped_up_at' => now()->toIso8601String()])
            ->delete('/documents/4')
            ->assertForbidden();

        $this->assertDatabaseHas('documents', ['id' => 4]);
    }

    public function test_secret_documents_require_a_trusted_network(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        // Aisha owns document 5 (Secret); ownership would allow view, but the
        // network guard runs first.
        $this->actingAs($aisha)
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->get('/documents/5')
            ->assertForbidden();

        $this->actingAs($aisha)
            ->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->get('/documents/5')
            ->assertOk();
    }

    public function test_destructive_actions_are_blocked_while_impersonating(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();
        $salma = User::where('email', 'salma@example.com')->firstOrFail();

        $this->actingAs($aisha)->post("/impersonate/{$salma->id}")->assertRedirect();

        // Aisha is now signed in as Salma with an impersonator flag. Even a
        // harmless-looking delete on Salma's own draft is blocked.
        $this->actingAs($salma)
            ->withSession(['impersonator_id' => $aisha->id])
            ->delete('/documents/3')
            ->assertForbidden();

        $this->assertDatabaseHas('documents', ['id' => 3]);
    }

    public function test_a_stale_step_up_does_not_count(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        $this->actingAs($aisha)
            ->withSession(['stepped_up_at' => now()->subMinutes(30)->toIso8601String()])
            ->delete('/documents/4')
            ->assertForbidden();
    }
}
