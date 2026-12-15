<?php

namespace Tests\Feature;

use Tests\TestCase;

class StatusTest extends TestCase
{
    /** A dokumentáció 11 táblája, pontosan ebben a sorrendben. */
    private const TABLES = ['users', 'projects', 'project_members', 'board_columns', 'labels', 'tasks',
        'task_labels', 'task_assignees', 'comments', 'activity_logs', 'notifications'];

    public function test_api_root_responds(): void
    {
        $this->getJson('/')->assertOk()->assertJson(['name' => 'Boardly API']);
    }

    public function test_status_lists_exactly_the_documented_tables(): void
    {
        $response = $this->getJson('/api/status')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('database.driver', 'sqlite');

        $this->assertSame(self::TABLES, array_column($response->json('database.tables'), 'name'));
    }

    public function test_status_follows_the_selected_language(): void
    {
        $this->getJson('/api/status', ['Accept-Language' => 'hu'])->assertJsonPath('locale', 'hu');
        $this->getJson('/api/status', ['Accept-Language' => 'en'])->assertJsonPath('locale', 'en');
    }
}
