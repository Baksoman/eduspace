<?php

namespace App\Http\Middleware;

use App\Models\Classroom;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClassOwner
{
    /**
     * Verify user is the owner of the class (for delete, archive operations).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $classroom = $request->route('classroom');

        if (!$classroom instanceof Classroom) {
            abort(404);
        }

        if (!$classroom->isOwner($request->user())) {
            abort(403, 'Only the class owner can perform this action.');
        }

        return $next($request);
    }
}
