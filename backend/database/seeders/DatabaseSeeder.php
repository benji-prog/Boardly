<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Bemutató adatok: négy felhasználó, két projekt és egy kitöltött Kanban-tábla.
 * Mind a 11 táblába kerül adat, így az adatbázis teljes szerkezete kipróbálható.
 * Belépés: demo@boardly.test / password (rendszeradminisztrátor: admin@boardly.test / password)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::create(['email' => 'demo@boardly.test', 'username' => 'demo', 'full_name' => 'Demo Felhasználó', 'password_hash' => 'password']);
        $anna = User::create(['email' => 'anna@boardly.test', 'username' => 'kiss_anna', 'full_name' => 'Kiss Anna', 'password_hash' => 'password']);
        $bence = User::create(['email' => 'bence@boardly.test', 'username' => 'nagy_bence', 'full_name' => 'Nagy Bence', 'password_hash' => 'password']);
        $admin = new User(['email' => 'admin@boardly.test', 'username' => 'admin', 'full_name' => 'Rendszergazda', 'password_hash' => 'password']);
        $admin->system_role = 'admin';
        $admin->save();

        $project = Project::create(['name' => 'Boardly fejlesztés', 'description' => 'A vizsgaremek fejlesztési feladatai.']);
        $project->members()->attach([
            $demo->id => ['role' => 'owner'],
            $anna->id => ['role' => 'manager'],
            $bence->id => ['role' => 'member'],
        ]);
        $this->log($demo, $project, 'project_created');

        $todo = $project->columns()->create(['name' => 'To do', 'sort_order' => 1000]);
        $doing = $project->columns()->create(['name' => 'In progress', 'sort_order' => 2000]);
        $done = $project->columns()->create(['name' => 'Done', 'sort_order' => 3000, 'is_done' => true]);

        $frontend = $project->labels()->create(['name' => 'Frontend', 'color' => '#2563eb']);
        $backend = $project->labels()->create(['name' => 'Backend', 'color' => '#16a34a']);
        $bug = $project->labels()->create(['name' => 'Hiba', 'color' => '#dc2626']);

        $tasks = [
            [$todo, 'Profiloldal elkészítése', 'medium', '+14 days', [$frontend], [$bence]],
            [$todo, 'Értesítések listája', 'low', null, [$frontend, $backend], []],
            [$todo, 'Statisztikai diagramok', 'low', '+30 days', [$frontend], [$anna]],
            [$doing, 'Kanban-tábla drag & drop', 'high', '+1 day', [$frontend], [$demo, $bence]],
            [$doing, 'Jogosultságok ellenőrzése az API-ban', 'urgent', '+3 days', [$backend], [$anna]],
            [$done, 'Adatbázis-migrációk', 'high', null, [$backend], [$anna]],
            [$done, 'Bejelentkezés és regisztráció', 'medium', null, [$frontend, $backend], [$demo]],
        ];

        $order = [];
        foreach ($tasks as [$column, $title, $priority, $due, $labels, $assignees]) {
            $order[$column->id] = ($order[$column->id] ?? 0) + 1000;

            $task = new Task(['title' => $title, 'priority' => $priority, 'due_date' => $due ? now()->modify($due)->toDateString() : null]);
            $task->project_id = $project->id;
            $task->column_id = $column->id;
            $task->sort_order = $order[$column->id];
            $task->created_by = $demo->id;
            $task->completed_at = $column->is_done ? now() : null;
            $task->save();

            $task->labels()->syncWithPivotValues(collect($labels)->pluck('id'), ['project_id' => $project->id]);
            $task->assignees()->syncWithPivotValues(collect($assignees)->pluck('id'), ['project_id' => $project->id]);
            $this->log($demo, $project, 'task_created', $task);
            foreach ($assignees as $assignee) {
                if ($assignee->id !== $demo->id) {
                    $this->notify($assignee, $demo, $project, 'task_assigned', $task);
                }
            }
        }

        $first = Task::where('title', 'Kanban-tábla drag & drop')->first();
        $comment = new Comment(['body' => 'A kártyák sorrendje mentés után is megmarad?']);
        $comment->task_id = $first->id;
        $comment->author_id = $anna->id;
        $comment->save();
        $this->log($anna, $project, 'comment_added', $first);

        // Második, kisebb projekt, amelyben a demo felhasználó csak tag.
        $other = Project::create(['name' => 'Szakdolgozat ütemterv', 'description' => 'Anna saját projektje.']);
        $other->members()->attach([$anna->id => ['role' => 'owner'], $demo->id => ['role' => 'member']]);
        $other->columns()->create(['name' => 'To do', 'sort_order' => 1000]);
        $other->columns()->create(['name' => 'Done', 'sort_order' => 2000, 'is_done' => true]);
        $this->log($anna, $other, 'project_created');
        $this->log($anna, $other, 'member_added', null, ['username' => $demo->username]);
        $this->notify($demo, $anna, $other, 'member_added');
    }

    private function log(User $actor, Project $project, string $event, ?Task $task = null, array $details = []): void
    {
        ActivityLog::create([
            'project_id' => $project->id,
            'task_id' => $task?->id,
            'actor_id' => $actor->id,
            'event_type' => $event,
            'details' => ($task ? ['title' => $task->title] : []) + $details ?: null,
        ]);
    }

    private function notify(User $recipient, User $actor, Project $project, string $type, ?Task $task = null): void
    {
        Notification::create([
            'recipient_id' => $recipient->id,
            'actor_id' => $actor->id,
            'project_id' => $project->id,
            'task_id' => $task?->id,
            'event_type' => $type,
        ]);
    }
}
