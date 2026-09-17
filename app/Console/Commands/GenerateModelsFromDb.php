<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * One-off generator that reverse-engineers app/Models/*.php from the
 * existing (legacy) golden_zeus schema: table names, PKs and FKs are
 * introspected from information_schema so relationships come out wired
 * automatically instead of being typed by hand for 79 tables.
 */
class GenerateModelsFromDb extends Command
{
    protected $signature = 'zeus:generate-models {--force}';

    protected $description = 'Generate Eloquent models for all golden_zeus tables from information_schema';

    private const SKIP_TABLES = [
        'migrations', 'sessions', 'cache', 'cache_locks',
        'jobs', 'job_batches', 'failed_jobs',
    ];

    public function handle(): int
    {
        $tables = DB::select("
            SELECT table_name FROM information_schema.tables
            WHERE table_schema = 'public' AND table_type = 'BASE TABLE'
            ORDER BY table_name
        ");
        $tables = array_map(fn ($t) => $t->table_name, $tables);
        $tables = array_values(array_diff($tables, self::SKIP_TABLES));

        $primaryKeys = $this->fetchPrimaryKeys($tables);
        $foreignKeys = $this->fetchForeignKeys($tables);

        // reverse map: referenced_table => list of [table, column, referenced_column]
        $reverse = [];
        foreach ($foreignKeys as $fk) {
            $reverse[$fk['referenced_table']][] = $fk;
        }

        $modelDir = app_path('Models');
        if (! is_dir($modelDir)) {
            mkdir($modelDir, 0755, true);
        }

        foreach ($tables as $table) {
            $class = $this->className($table);
            $path = $modelDir.'/'.$class.'.php';

            if (file_exists($path) && ! $this->option('force')) {
                $this->line("skip (exists): {$class}");

                continue;
            }

            $pk = $primaryKeys[$table] ?? [];
            $composite = count($pk) > 1;
            $singlePk = count($pk) === 1 ? $pk[0] : null;

            $body = "<?php\n\nnamespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Model;\n";
            $body .= "\nclass {$class} extends Model\n{\n";
            $body .= "    protected \$table = '{$table}';\n";

            if ($composite) {
                $body .= '    protected $primaryKey = null;'."\n";
                $body .= '    public $incrementing = false;'."\n";
            } elseif ($singlePk) {
                $body .= "    protected \$primaryKey = '{$singlePk}';\n";
            }

            $body .= "    public \$timestamps = false;\n";
            $body .= '    protected $guarded = ['.($composite || ! $singlePk ? '' : "'{$singlePk}'").'];'."\n";

            // belongsTo (this table has the FK column)
            foreach ($this->fksFor($foreignKeys, $table) as $fk) {
                $relatedClass = $this->className($fk['referenced_table']);
                $method = $this->relationName($fk['referenced_table']);
                $body .= "\n    public function {$method}()\n    {\n";
                $body .= "        return \$this->belongsTo(\\App\\Models\\{$relatedClass}::class, '{$fk['column']}', '{$fk['referenced_column']}');\n    }\n";
            }

            // hasMany (other tables have a FK pointing at this table)
            foreach ($reverse[$table] ?? [] as $fk) {
                $relatedClass = $this->className($fk['table']);
                $method = $this->pluralize($fk['table']);
                // avoid collisions when a table has more than one FK to the same parent
                $suffix = count(array_filter($foreignKeys, fn ($f) => $f['table'] === $fk['table'] && $f['referenced_table'] === $table)) > 1
                    ? '_'.$fk['column']
                    : '';
                $method = Str::camel($method.$suffix);
                $body .= "\n    public function {$method}()\n    {\n";
                $body .= "        return \$this->hasMany(\\App\\Models\\{$relatedClass}::class, '{$fk['column']}', '{$fk['referenced_column']}');\n    }\n";
            }

            $body .= "}\n";

            file_put_contents($path, $body);
            $this->info("generated: {$class} ({$table})");
        }

        return self::SUCCESS;
    }

    private function fetchPrimaryKeys(array $tables): array
    {
        $rows = DB::select("
            SELECT tc.table_name, kcu.column_name
            FROM information_schema.table_constraints tc
            JOIN information_schema.key_column_usage kcu
              ON tc.constraint_name = kcu.constraint_name AND tc.table_schema = kcu.table_schema
            WHERE tc.constraint_type = 'PRIMARY KEY' AND tc.table_schema = 'public'
            ORDER BY tc.table_name, kcu.ordinal_position
        ");
        $out = [];
        foreach ($rows as $r) {
            $out[$r->table_name][] = $r->column_name;
        }

        return $out;
    }

    /**
     * Reads pg_constraint directly (conkey/confkey arrays) instead of joining
     * information_schema.key_column_usage + constraint_column_usage, which
     * produces a cartesian product of columns for multi-column FKs. Only
     * single-column FKs are returned — Eloquent's belongsTo/hasMany can't
     * represent composite-key relations anyway, so those are left as plain
     * columns for the module to join on manually.
     */
    private function fetchForeignKeys(array $tables): array
    {
        $rows = DB::select("
            SELECT
                con.conrelid::regclass::text AS table_name,
                con.confrelid::regclass::text AS referenced_table,
                (SELECT attname FROM pg_attribute WHERE attrelid = con.conrelid AND attnum = con.conkey[1]) AS column_name,
                (SELECT attname FROM pg_attribute WHERE attrelid = con.confrelid AND attnum = con.confkey[1]) AS referenced_column
            FROM pg_constraint con
            WHERE con.contype = 'f'
              AND array_length(con.conkey, 1) = 1
              AND con.connamespace = 'public'::regnamespace
        ");
        $out = [];
        foreach ($rows as $r) {
            if (! in_array($r->table_name, $tables) || ! in_array($r->referenced_table, $tables)) {
                continue;
            }
            $out[] = [
                'table' => $r->table_name,
                'column' => $r->column_name,
                'referenced_table' => $r->referenced_table,
                'referenced_column' => $r->referenced_column,
            ];
        }

        return $out;
    }

    private function fksFor(array $foreignKeys, string $table): array
    {
        return array_values(array_filter($foreignKeys, fn ($fk) => $fk['table'] === $table));
    }

    private function className(string $table): string
    {
        return Str::studly($table);
    }

    private function relationName(string $referencedTable): string
    {
        return Str::camel($referencedTable);
    }

    private function pluralize(string $word): string
    {
        if (preg_match('/s$/i', $word)) {
            return $word; // already plural-looking (cobros, permisos, trabajos_realizados...)
        }

        return preg_match('/[aeiou]$/i', $word) ? $word.'s' : $word.'es';
    }
}
