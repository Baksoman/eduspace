<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassworkTargetClass extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'source_classwork_id',
        'class_id',
    ];

    public function sourceClasswork(): BelongsTo
    {
        return $this->belongsTo(Classwork::class, 'source_classwork_id');
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }
}
