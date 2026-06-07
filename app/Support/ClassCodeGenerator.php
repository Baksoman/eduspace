<?php

namespace App\Support;

use Illuminate\Support\Str;
use App\Models\Classroom;

class ClassCodeGenerator
{
    /**
     * Generate a unique class code.
     */
    public static function generate(int $length = 7): string
    {
        do {
            $code = strtolower(Str::random($length));
            // Remove ambiguous characters
            $code = str_replace(['0', 'o', 'l', '1', 'i'], ['a', 'b', 'c', 'd', 'e'], $code);
        } while (Classroom::where('class_code', $code)->exists());

        return $code;
    }
}
