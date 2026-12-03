<?php

namespace Tests\Feature\Authorization;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExplorerTest extends TestCase
{
    use RefreshDatabase;

    private function explore(array $overrides = [])
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        return $this->actingAs($aisha)->post('/explorer', array_merge([
            'user_id' => $aisha->id,
            'document_id' => 2,
            'action' => 'view',
            'time' => '10:00',
            'ip' => '127.0.0.1',
        ], $overrides));
    }

    public function test_the_explorer_explains_an_allow(): void
    {
        $this->explore()
            ->assertOk()
            ->assertSee('Allowed')
            ->assertSee('decided by')
            ->assertSee('role-permission');
    }

    public function test_the_explorer_explains_a_deny_with_the_deciding_rule(): void
    {
        $omar = User::where('email', 'omar@example.com')->firstOrFail();

        $this->explore(['user_id' => $omar->id, 'document_id' => 3, 'action' => 'update'])
            ->assertOk()
            ->assertSee('Denied')
            ->assertSee('department-match')
            ->assertSee('Department mismatch');
    }

    public function test_the_explorer_shows_why_other_rules_did_not_fire(): void
    {
        $this->explore()
            ->assertOk()
            ->assertSee('abstain')
            ->assertSee('ownership')
            ->assertSee('clearance');
    }

    public function test_a_context_change_flips_the_outcome(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        // Same user, same document, same action, same step-up: only the clock moves.
        $this->explore([
            'document_id' => 4, 'action' => 'delete', 'time' => '23:00', 'stepped_up' => '1',
        ])->assertOk()->assertSee('Denied')->assertSee('business-hours');

        $this->explore([
            'document_id' => 4, 'action' => 'delete', 'time' => '10:00', 'stepped_up' => '1',
        ])->assertOk()->assertSee('Allowed');
    }

    public function test_the_explorer_never_writes_anything(): void
    {
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        $this->explore(['document_id' => 4, 'action' => 'delete', 'time' => '10:00', 'stepped_up' => '1']);

        $this->assertDatabaseHas('documents', ['id' => 4]);
        $this->assertNull(Document::find(4)->published_at);
    }
}
