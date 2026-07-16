<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'assigned_to', 'related_type', 'related_id', 'title', 'type', 'urgency', 'status', 'description', 'admin_response', 'approved_by', 'approved_at', 'resolved_at'])]
class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ReportReply::class);
    }
}
