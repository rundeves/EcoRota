<?php

namespace App\Http\Middleware;

use App\Support\Access;
use Closure;
use Illuminate\Http\Request;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $perm)
    {
        $u = $request->user();
        abort_unless($u && $u->is_active, 403, 'Utilizador inactivo.');

        $role = (string) ($u->role ?? 'motorista');
        abort_unless(Access::can($role, $perm), 403, 'Sem permissão para aceder a esta área.');

        return $next($request);
    }
}
