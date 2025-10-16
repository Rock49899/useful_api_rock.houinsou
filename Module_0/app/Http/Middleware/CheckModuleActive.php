<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next, $moduleId)
    {
        $user = $request->user();

        $isActive = $user->modules()
            ->where('modules.id', $moduleId)
            ->wherePivot('active', true);

        if (! $isActive) {
            return response()->json([
                'error' => 'Module inactive.'
            ]);
        }

        return $next($request);
    }
}






