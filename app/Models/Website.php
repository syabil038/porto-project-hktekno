<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['server_id', 'database_connection_id', 'created_by', 'name', 'address', 'thumbnail', 'status', 'expires_at', 'description'])]
class Website extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
        ];
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    public function projectDatabase(): BelongsTo
    {
        return $this->belongsTo(ProjectDatabase::class, 'database_connection_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
