<?php

namespace Tests\Feature\Authorization;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_role_grant_allows_the_action(): void
    {
        $salma = User::where('email', 'salma@example.com')->firstOrFail();

        // Staff has document.view; the attribute rules agree for her own team doc.
        $this->actingAs($salma)->get('/documents/3')->assertOk();
    }

    public function test_a_missing_permission_denies_even_the_owner(): void
    {
        $salma = User::where('email', 'salma@example.com')->firstOrFail();

        // Salma owns document 3, but ownership never grants delete and staff
        // has no document.delete permission.
        $this->actingAs($salma)->delete('/documents/3')->assertForbidden();
    }

    public function test_an_auditor_can_view_but_not_write(): void
    {
        $mona = User::where('email', 'mona@example.com')->firstOrFail();

        $this->actingAs($mona)->get('/documents/1')->assertOk();
        $this->actingAs($mona)->get('/documents/1/edit')->assertForbidden();
        $this->actingAs($mona)->get('/documents/create')->assertForbidden();
    }

    public function test_only_admins_may_impersonate(): void
    {
        $salma = User::where('email', 'salma@example.com')->firstOrFail();
        $karim = User::where('email', 'karim@example.com')->firstOrFail();
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        $this->actingAs($salma)->post("/impersonate/{$karim->id}")->assertForbidden();
        $this->actingAs($aisha)->post("/impersonate/{$salma->id}")->assertRedirect();
    }
}
