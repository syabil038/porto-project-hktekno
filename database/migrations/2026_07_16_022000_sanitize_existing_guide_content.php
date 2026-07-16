<?php

use App\Support\GuideContentSanitizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('guides') || ! Schema::hasColumn('guides', 'content')) {
            return;
        }

        $sanitizer = app(GuideContentSanitizer::class);

        DB::table('guides')
            ->orderBy('id')
            ->select(['id', 'content'])
            ->get()
            ->each(function ($guide) use ($sanitizer): void {
                DB::table('guides')
                    ->where('id', $guide->id)
                    ->update(['content' => $sanitizer->clean($guide->content)]);
            });
    }

    public function down(): void
    {
        // Sanitized guide content cannot be restored safely.
    }
};
