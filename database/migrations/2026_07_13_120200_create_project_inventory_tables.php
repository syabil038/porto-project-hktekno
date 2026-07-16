<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('servers')) {
            Schema::create('servers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name');
                $table->string('ip_address', 45)->nullable();
                $table->string('username')->nullable();
                $table->string('password')->nullable();
                $table->string('root_password')->nullable();
                $table->string('thumbnail')->nullable();
                $table->string('status')->default('online');
                $table->date('expires_at')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            Schema::table('servers', function (Blueprint $table) {
                if (! Schema::hasColumn('servers', 'created_by')) {
                    $table->foreignId('created_by')->nullable()->after('id')->constrained('users')->nullOnDelete();
                }

                if (! Schema::hasColumn('servers', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        if (! Schema::hasTable('database_connections')) {
            Schema::create('database_connections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('website_id')->nullable()->index();
                $table->foreignId('server_id')->nullable()->constrained('servers')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name');
                $table->string('username')->nullable();
                $table->string('password')->nullable();
                $table->string('status')->default('online');
                $table->text('description')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            Schema::table('database_connections', function (Blueprint $table) {
                if (! Schema::hasColumn('database_connections', 'created_by')) {
                    $table->foreignId('created_by')->nullable()->after('server_id')->constrained('users')->nullOnDelete();
                }

                if (! Schema::hasColumn('database_connections', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        if (! Schema::hasTable('websites')) {
            Schema::create('websites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('server_id')->nullable()->constrained('servers')->nullOnDelete();
                $table->foreignId('database_connection_id')->nullable()->constrained('database_connections')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name');
                $table->string('address')->unique();
                $table->string('thumbnail')->nullable();
                $table->string('status')->default('online');
                $table->date('expires_at')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            Schema::table('websites', function (Blueprint $table) {
                if (! Schema::hasColumn('websites', 'database_connection_id')) {
                    $table->foreignId('database_connection_id')->nullable()->after('server_id')->constrained('database_connections')->nullOnDelete();
                }

                if (! Schema::hasColumn('websites', 'created_by')) {
                    $table->foreignId('created_by')->nullable()->after('database_connection_id')->constrained('users')->nullOnDelete();
                }

                if (! Schema::hasColumn('websites', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        if (! Schema::hasTable('guides')) {
            Schema::create('guides', function (Blueprint $table) {
                $table->id();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('thumbnail')->nullable();
                $table->longText('content');
                $table->string('status')->default('published');
                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            Schema::table('guides', function (Blueprint $table) {
                if (! Schema::hasColumn('guides', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('guides', fn (Blueprint $table) => Schema::hasColumn('guides', 'deleted_at') ? $table->dropSoftDeletes() : null);
        Schema::table('websites', fn (Blueprint $table) => Schema::hasColumn('websites', 'deleted_at') ? $table->dropSoftDeletes() : null);
        Schema::table('database_connections', fn (Blueprint $table) => Schema::hasColumn('database_connections', 'deleted_at') ? $table->dropSoftDeletes() : null);
        Schema::table('servers', fn (Blueprint $table) => Schema::hasColumn('servers', 'deleted_at') ? $table->dropSoftDeletes() : null);
    }
};
