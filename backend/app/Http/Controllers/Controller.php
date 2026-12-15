<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * A bejelentkezett felhasználó szerepköre a projektben.
     * Ha nem tag, 404-et adunk, hogy a projekt létezése se derüljön ki.
     */
    protected function roleIn(Request $request, Project $project): string
    {
        $role = $project->roleOf($request->user());
        abort_if($role === null, 404);

        return $role;
    }

    /** Csak a felsorolt szerepkörök számára engedett művelet. */
    protected function requireRole(Request $request, Project $project, array $roles): string
    {
        $role = $this->roleIn($request, $project);
        abort_unless(in_array($role, $roles, true), 403, __('You do not have permission for this action.'));

        return $role;
    }

    /** Az archivált projekt csak olvasható. */
    protected function requireWritable(Project $project): void
    {
        abort_if($project->archived_at !== null, 409, __('This project is archived and read-only.'));
    }
}
