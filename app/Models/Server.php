<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['created_by', 'name', 'ip_address', 'username', 'password', 'root_password', 'thumbnail', 'status', 'expires_at', 'description'])]
class Server extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
            'password' => 'encrypted',
            'root_password' => 'encrypted',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class);
    }

    public function projectDatabases(): HasMany
    {
        return $this->hasMany(ProjectDatabase::class);
    }
}
