<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class EnsureStaffHasRole {
    public function handle(Request $request, Closure $next, ...$roles){
        $user = $request->user(); // expects staff authenticated
        if (! $user || ! in_array($user->role, $roles)) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
