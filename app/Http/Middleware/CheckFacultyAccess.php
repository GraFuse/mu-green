<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFacultyAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $facultyId = (int) $request->session()->get('selected_faculty_id');

        if (! $user?->canAccessFaculty($facultyId)) {
            abort(403);
        }

        return $next($request);
    }
}
