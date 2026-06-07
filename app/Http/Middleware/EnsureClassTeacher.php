<?php

namespace App\Http\Middleware;

use App\Models\Classroom;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClassTeacher
{
    /**
     * Verify user has teacher or co_teacher role in the class.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $classroom = $request->route('classroom');

        if (!$classroom instanceof Classroom) {
            abort(404);
        }

        if (!$classroom->isTeacherOrCoTeacher($request->user())) {
            abort(403, 'Only teachers can perform this action.');
        }

        return $next($request);
    }
}
