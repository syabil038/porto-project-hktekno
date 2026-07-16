<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['website_id', 'server_id', 'created_by', 'name', 'username', 'password', 'status', 'description'])]
class ProjectDatabase extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'database_connections';

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class, 'database_connection_id');
    }
}
