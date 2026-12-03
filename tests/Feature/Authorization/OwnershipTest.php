<?php

namespace Tests\Feature\Authorization;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_may_update_without_a_role_permission(): void
    {
        $karim = User::where('email', 'karim@example.com')->firstOrFail();

        // Karim is staff: no document.update permission, but he owns document 6.
        $this->actingAs($karim)->get('/documents/6/edit')->assertOk();

        $this->actingAs($karim)->put('/documents/6', [
            'title' => 'Support Escalation Playbook v2',
            'body' => 'Updated playbook.',
            'department' => 'Engineering',
            'sensitivity' => 2,
        ])->assertRedirect('/documents/6');

        $this->assertDatabaseHas('documents', ['id' => 6, 'title' => 'Support Escalation Playbook v2']);
    }

    public function test_a_non_owner_without_permission_is_denied(): void
    {
        $salma = User::where('email', 'salma@example.com')->firstOrFail();

        // Salma is staff too, but document 6 belongs to Karim and is in Engineering.
        $this->actingAs($salma)->get('/documents/6/edit')->assertForbidden();
    }

    public function test_ownership_cannot_be_spoofed_on_create(): void
    {
        $salma = User::where('email', 'salma@example.com')->firstOrFail();
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        $this->actingAs($salma)->post('/documents', [
            'title' => 'Forged Ownership Attempt',
            'body' => 'Trying to become someone else.',
            'department' => 'Marketing',
            'sensitivity' => 1,
            'owner_id' => $aisha->id,
        ])->assertRedirect();

        $document = Document::where('title', 'Forged Ownership Attempt')->firstOrFail();
        $this->assertSame($salma->id, $document->owner_id);
    }

    public function test_ownership_cannot_be_spoofed_on_update(): void
    {
        $karim = User::where('email', 'karim@example.com')->firstOrFail();
        $aisha = User::where('email', 'aisha@example.com')->firstOrFail();

        $this->actingAs($karim)->put('/documents/6', [
            'title' => 'Support Escalation Playbook',
            'body' => 'Same body.',
            'department' => 'Engineering',
            'sensitivity' => 2,
            'owner_id' => $aisha->id,
        ])->assertRedirect();

        $this->assertSame($karim->id, Document::findOrFail(6)->owner_id);
    }
}
