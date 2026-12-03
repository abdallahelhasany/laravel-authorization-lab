<?php

namespace Tests\Feature\Authorization;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbacTest extends TestCase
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

    public function test_a_department_mismatch_vetoes_a_role_grant(): void
    {
        $omar = User::where('email', 'omar@example.com')->firstOrFail();

        // Omar is a manager with document.update and document.publish, but
        // document 3 belongs to Marketing and Omar is in Engineering.
        $this->actingAs($omar)->get('/documents/3/edit')->assertForbidden();
        $this->actingAs($omar)->post('/documents/3/publish')->assertForbidden();
    }

    public function test_clearance_below_sensitivity_denies(): void
    {
        $salma = User::where('email', 'salma@example.com')->firstOrFail();

        // Document 4 is Confidential (3); Salma's clearance is 2.
        $this->actingAs($salma)->get('/documents/4')->assertForbidden();
    }

    public function test_matching_attributes_allow_within_the_role_grant(): void
    {
        $omar = User::where('email', 'omar@example.com')->firstOrFail();

        // Omar: manager, Engineering, clearance 3. Document 2: Engineering,
        // sensitivity 2, owned by Omar's teammate. RBAC grants, ABAC agrees.
        $this->actingAs($omar)->get('/documents/2/edit')->assertOk();
    }
}
