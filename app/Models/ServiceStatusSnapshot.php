<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['snapshot_date', 'asset_type', 'asset_id', 'asset_name', 'category', 'status', 'checked_at'])]
class ServiceStatusSnapshot extends Model
{
    protected function casts(): array
    {
        return [
            'snapshot_date' => 'date',
            'checked_at' => 'datetime',
        ];
    }
}
