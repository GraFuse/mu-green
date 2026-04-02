<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFacultyContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('selected_faculty_id') || ! $request->session()->has('selected_fiscal_year')) {
            return redirect()->route('select-context');
        }

        return $next($request);
    }
}
