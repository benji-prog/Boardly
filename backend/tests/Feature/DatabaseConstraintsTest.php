<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Az adatbázisszintű ellenőrzések (CHECK, idegen kulcsok) a hibás adatot az alkalmazás nélkül is elutasítják. */
class DatabaseConstraintsTest extends TestCase
{
    private function insertUser(array $values): void
    {
        DB::table('users')->insert($values + ['email' => 'a@example.com', 'username' => 'anna', 'full_name' => 'Anna', 'password_hash' => 'x']);
    }

    public function test_valid_row_is_accepted(): void
    {
        $this->insertUser([]);
        $this->assertDatabaseHas('users', ['username' => 'anna', 'theme' => 'system', 'is_active' => 1]);
    }

    public function test_upper_case_email_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->insertUser(['email' => 'Anna@Example.com']);
    }

    public function test_too_long_username_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->insertUser(['username' => str_repeat('a', 31)]);
    }

    public function test_username_with_invalid_characters_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->insertUser(['username' => 'kiss-anna']);
    }

    public function test_unknown_theme_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->insertUser(['theme' => 'pink']);
    }

    public function test_invalid_date_is_rejected(): void
    {
        $this->insertUser([]);
        DB::table('projects')->insert(['id' => 1, 'name' => 'A']);
        DB::table('board_columns')->insert(['id' => 1, 'project_id' => 1, 'name' => 'To do', 'sort_order' => 1000]);

        $this->expectException(QueryException::class);
        DB::table('tasks')->insert(['project_id' => 1, 'column_id' => 1, 'title' => 'X', 'sort_order' => 1000, 'created_by' => 1, 'due_date' => '2027-02-30']);
    }

    public function test_upper_case_colour_is_rejected(): void
    {
        DB::table('projects')->insert(['id' => 1, 'name' => 'A']);

        $this->expectException(QueryException::class);
        DB::table('labels')->insert(['project_id' => 1, 'name' => 'Hiba', 'color' => '#FF0000']);
    }

    public function test_task_cannot_reference_a_column_of_another_project(): void
    {
        $this->insertUser([]);
        DB::table('projects')->insert([['id' => 1, 'name' => 'A'], ['id' => 2, 'name' => 'B']]);
        DB::table('board_columns')->insert(['id' => 10, 'project_id' => 2, 'name' => 'To do', 'sort_order' => 1000]);

        $this->expectException(QueryException::class);
        DB::table('tasks')->insert(['project_id' => 1, 'column_id' => 10, 'title' => 'X', 'sort_order' => 1000, 'created_by' => 1]);
    }
}
