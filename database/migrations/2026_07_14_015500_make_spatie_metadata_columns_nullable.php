<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('permissions')) {
            DB::statement('ALTER TABLE permissions MODIFY label VARCHAR(255) NULL');
            DB::statement('ALTER TABLE permissions MODIFY `group` VARCHAR(255) NULL');
        }

        if (Schema::hasTable('roles')) {
            DB::statement('ALTER TABLE roles MODIFY label VARCHAR(255) NULL');
            DB::statement('ALTER TABLE roles MODIFY description TEXT NULL');
        }
    }

    public function down(): void
    {
        //
    }
};
