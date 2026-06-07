<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    use HasUuids;

    protected $fillable = [
        'class_id',
        'name',
        'order_index',
    ];

    // ─── Relationships ───────────────────────────

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function classworks(): HasMany
    {
        return $this->hasMany(Classwork::class)->orderBy('order_index');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }
}
