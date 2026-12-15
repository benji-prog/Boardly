<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Létrehozza az adatbázist a database/boardly.sql fájlból.
 * A fájl pontosan a dokumentációban leírt 11 táblát tartalmazza; más tábla nem jön létre.
 */
class InstallCommand extends Command
{
    protected $signature = 'boardly:install
                            {--seed : Bemutató adatok betöltése}
                            {--force : A meglévő adatbázis felülírása kérdés nélkül}';

    protected $description = 'Az SQLite adatbázis létrehozása a database/boardly.sql fájlból';

    public function handle(): int
    {
        $path = config('database.connections.sqlite.database');
        $schema = database_path('boardly.sql');

        if (file_exists($path) && filesize($path) > 0 && ! $this->option('force')
            && ! $this->confirm("A(z) {$path} adatbázis már létezik. Felülírjuk?")) {
            $this->warn('Az adatbázis nem változott.');

            return self::FAILURE;
        }

        DB::disconnect('sqlite');
        file_put_contents($path, '');
        DB::reconnect('sqlite');

        DB::unprepared(file_get_contents($schema));
        $tables = DB::table('sqlite_master')->where('type', 'table')->orderBy('rowid')->pluck('name');
        $this->info("Az adatbázis elkészült ({$tables->count()} tábla): ".$tables->join(', '));

        if ($this->option('seed')) {
            $this->call('db:seed', ['--force' => true]);
        }

        return self::SUCCESS;
    }
}
