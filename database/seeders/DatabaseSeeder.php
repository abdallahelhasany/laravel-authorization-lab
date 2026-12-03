<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = collect(['view', 'create', 'update', 'publish', 'delete'])
            ->mapWithKeys(fn (string $action) => [
                $action => Permission::create([
                    'key' => "document.{$action}",
                    'name' => ucfirst($action).' documents',
                ]),
            ]);

        $admin = Role::create(['key' => 'admin', 'name' => 'Admin']);
        $manager = Role::create(['key' => 'manager', 'name' => 'Manager']);
        $staff = Role::create(['key' => 'staff', 'name' => 'Staff']);
        $auditor = Role::create(['key' => 'auditor', 'name' => 'Auditor']);

        $admin->permissions()->attach($permissions->pluck('id'));
        $manager->permissions()->attach($permissions->only(['view', 'create', 'update', 'publish'])->pluck('id'));
        $staff->permissions()->attach($permissions->only(['view', 'create'])->pluck('id'));
        $auditor->permissions()->attach($permissions->only(['view'])->pluck('id'));

        $password = Hash::make('password');

        $aisha = User::create([
            'name' => 'Aisha Rahman', 'email' => 'aisha@example.com', 'password' => $password,
            'department' => 'Engineering', 'clearance_level' => 5,
        ]);
        $aisha->roles()->attach($admin);

        $omar = User::create([
            'name' => 'Omar Fathy', 'email' => 'omar@example.com', 'password' => $password,
            'department' => 'Engineering', 'clearance_level' => 3,
        ]);
        $omar->roles()->attach($manager);

        $salma = User::create([
            'name' => 'Salma Nader', 'email' => 'salma@example.com', 'password' => $password,
            'department' => 'Marketing', 'clearance_level' => 2,
        ]);
        $salma->roles()->attach($staff);

        $karim = User::create([
            'name' => 'Karim Adel', 'email' => 'karim@example.com', 'password' => $password,
            'department' => 'Engineering', 'clearance_level' => 1,
        ]);
        $karim->roles()->attach($staff);

        $mona = User::create([
            'name' => 'Mona Sherif', 'email' => 'mona@example.com', 'password' => $password,
            'department' => 'Finance', 'clearance_level' => 2,
        ]);
        $mona->roles()->attach($auditor);

        Document::create([
            'title' => 'Employee Handbook',
            'body' => "Company policies, benefits and day-to-day guidance for every employee.\n\nCovers leave, expenses, conduct and the onboarding checklist.",
            'department' => 'General', 'sensitivity' => 1, 'owner_id' => $aisha->id,
            'published_at' => now()->subDays(30),
        ]);

        Document::create([
            'title' => 'Engineering Onboarding Guide',
            'body' => "How new engineers set up their environment, pick a first ticket and ship in week one.\n\nIncludes the review checklist and the deploy calendar.",
            'department' => 'Engineering', 'sensitivity' => 2, 'owner_id' => $omar->id,
            'published_at' => now()->subDays(14),
        ]);

        Document::create([
            'title' => 'Marketing Campaign Plan Q1',
            'body' => "Channels, budgets and launch dates for the first-quarter campaign.\n\nDraft under review by the marketing team.",
            'department' => 'Marketing', 'sensitivity' => 2, 'owner_id' => $salma->id,
        ]);

        Document::create([
            'title' => 'Infrastructure Cost Analysis',
            'body' => "Breakdown of hosting spend by service, with three cost-reduction scenarios.\n\nPrepared for the quarterly planning meeting.",
            'department' => 'Engineering', 'sensitivity' => 3, 'owner_id' => $karim->id,
        ]);

        Document::create([
            'title' => 'Merger Negotiation Notes',
            'body' => "Private notes from the negotiation sessions, including valuation ranges and fallback positions.\n\nAccess restricted to trusted networks.",
            'department' => 'Finance', 'sensitivity' => 4, 'owner_id' => $aisha->id,
        ]);

        Document::create([
            'title' => 'Support Escalation Playbook',
            'body' => "How to triage and escalate customer incidents, with on-call handoff steps.\n\nMaintained by the engineering support rotation.",
            'department' => 'Engineering', 'sensitivity' => 2, 'owner_id' => $karim->id,
            'published_at' => now()->subDays(7),
        ]);
    }
}
