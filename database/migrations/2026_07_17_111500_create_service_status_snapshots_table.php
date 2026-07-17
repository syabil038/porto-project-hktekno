<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_status_snapshots', function (Blueprint $table) {
            $table->id();
            $table->date('snapshot_date');
            $table->string('asset_type');
            $table->unsignedBigInteger('asset_id');
            $table->string('asset_name');
            $table->string('category');
            $table->string('status');
            $table->timestamp('checked_at');
            $table->timestamps();

            $table->unique(['snapshot_date', 'asset_type', 'asset_id'], 'service_snapshots_unique_asset_day');
            $table->index(['snapshot_date', 'category']);
            $table->index(['category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_status_snapshots');
    }
};
