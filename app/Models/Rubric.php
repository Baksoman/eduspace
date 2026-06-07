<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rubric extends Model
{
    use HasUuids;

    protected $fillable = [
        'classwork_id',
        'title',
    ];

    public function classwork(): BelongsTo
    {
        return $this->belongsTo(Classwork::class);
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(RubricCriteria::class)->orderBy('order_index');
    }

    /**
     * Get total max points across all criteria.
     */
    public function totalMaxPoints(): float
    {
        return $this->criteria->sum('max_points');
    }
}
