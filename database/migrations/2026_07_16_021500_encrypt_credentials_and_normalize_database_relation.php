<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('servers')) {
            foreach (['password', 'root_password'] as $column) {
                $this->encryptColumn('servers', $column);
            }
        }

        if (Schema::hasTable('database_connections')) {
            $this->encryptColumn('database_connections', 'password');

            if (Schema::hasColumn('database_connections', 'website_id') && Schema::hasColumn('websites', 'database_connection_id')) {
                DB::table('database_connections')
                    ->whereNotNull('website_id')
                    ->orderBy('id')
                    ->select(['id', 'website_id'])
                    ->get()
                    ->each(function ($database): void {
                        DB::table('websites')
                            ->where('id', $database->website_id)
                            ->whereNull('database_connection_id')
                            ->update(['database_connection_id' => $database->id]);
                    });
            }

            if (Schema::hasColumn('websites', 'database_connection_id') && ! $this->hasIndex('websites', 'websites_database_connection_id_unique')) {
                $this->cleanDuplicateWebsiteDatabaseRelations();

                Schema::table('websites', function (Blueprint $table): void {
                    $table->unique('database_connection_id', 'websites_database_connection_id_unique');
                });
            }
        }
    }

    public function down(): void
    {
        // Credentials intentionally remain encrypted after rollback.
    }

    private function encryptColumn(string $table, string $column): void
    {
        if (! Schema::hasColumn($table, $column)) {
            return;
        }

        DB::table($table)
            ->whereNotNull($column)
            ->orderBy('id')
            ->select(['id', $column])
            ->get()
            ->each(function ($row) use ($table, $column): void {
                if ($row->{$column} === '') {
                    return;
                }

                try {
                    Crypt::decryptString($row->{$column});
                    return;
                } catch (Throwable) {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update([$column => Crypt::encryptString($row->{$column})]);
                }
            });
    }

    private function hasIndex(string $table, string $index): bool
    {
        return collect(DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$index]))->isNotEmpty();
    }

    private function cleanDuplicateWebsiteDatabaseRelations(): void
    {
        if (Schema::hasColumn('websites', 'deleted_at')) {
            DB::table('websites')
                ->whereNotNull('deleted_at')
                ->whereNotNull('database_connection_id')
                ->update(['database_connection_id' => null]);
        }

        DB::table('websites')
            ->whereNull('deleted_at')
            ->whereNotNull('database_connection_id')
            ->select('database_connection_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('database_connection_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->each(function ($duplicate): void {
                DB::table('websites')
                    ->where('database_connection_id', $duplicate->database_connection_id)
                    ->where('id', '!=', $duplicate->keep_id)
                    ->update(['database_connection_id' => null]);
            });
    }
};
