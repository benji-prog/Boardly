<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * A szerver és az adatbázis állapota. A kliens ezzel ellenőrzi, hogy eléri-e a szervert,
 * és hogy az adatbázis a dokumentáció szerinti táblákkal elkészült-e.
 */
class StatusController extends Controller
{
    public function __invoke(Request $request)
    {
        try {
            $tables = DB::table('sqlite_master')->where('type', 'table')->orderBy('rowid')->pluck('name');
        } catch (\Throwable) {
            return response()->json(['status' => 'error', 'message' => __('The database is not available.')], 503);
        }
        // A sorok számát csak a rendszeradminisztrátor látja.
        $showRows = $request->user()?->system_role === 'admin';

        return [
            'status' => 'ok',
            'app' => config('app.name'),
            'locale' => app()->getLocale(),
            'database' => [
                'driver' => DB::connection()->getDriverName(),
                'version' => DB::scalar('select sqlite_version()'),
                'tables' => $tables->map(fn (string $name) => [
                    'name' => $name,
                    'columns' => count(DB::select("pragma table_info({$name})")),
                    'rows' => $showRows ? DB::table($name)->count() : null,
                ]),
            ],
        ];
    }
}
