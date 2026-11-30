<?php
namespace App\Http\Middleware;
use Closure;
class RoleMiddleware {
  function handle($request, Closure $next, $role) {
    abort_unless($request->user() && $request->user()->role === $role, 403, 'Akses ditolak.');
    return $next($request);
  }
}
