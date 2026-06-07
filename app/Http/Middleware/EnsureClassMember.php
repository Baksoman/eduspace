<?php

namespace App\Http\Middleware;

use App\Models\ClassMember;
use App\Models\Classroom;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClassMember
{
    /**
     * Verify user is a member of the class being accessed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $classroom = $request->route('classroom');

        if (!$classroom instanceof Classroom) {
            abort(404);
        }

        $user = $request->user();
        $membership = ClassMember::where('class_id', $classroom->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$membership) {
            abort(403, 'You are not a member of this class.');
        }

        // Share membership with the request for downstream use
        $request->merge(['class_membership' => $membership]);

        return $next($request);
    }
}
