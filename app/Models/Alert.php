<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'type',
        'severity',
        'title',
        'message',
        'entity_type',
        'entity_id',
        'metadata',
        'resolved_at',
    ];

    protected $casts = [
        'metadata'    => 'array',
        'resolved_at' => 'datetime',
    ];

    public function entity()
    {
        return $this->morphTo();
    }

    public function scopeActive($query)
    {
        return $query->whereNull('resolved_at');
    }

    public function resolve(): void
    {
        $this->update(['resolved_at' => now()]);
    }
}
