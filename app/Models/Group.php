<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Group extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'classwork_id',
        'name',
        'description',
    ];

    public function classwork(): BelongsTo
    {
        return $this->belongsTo(Classwork::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(GroupMember::class);
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(GroupSubtask::class);
    }
}
