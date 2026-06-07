<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupMember extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'group_id',
        'user_id',
        'is_leader',
        'nudges_count',
        'weekly_nudges_count',
        'nudge_week_started_at',
        'escalated_at',
    ];

    protected $casts = [
        'is_leader' => 'boolean',
        'nudges_count' => 'integer',
        'weekly_nudges_count' => 'integer',
        'nudge_week_started_at' => 'datetime',
        'escalated_at' => 'datetime',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
