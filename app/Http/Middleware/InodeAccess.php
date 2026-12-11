<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Route middleware "inode:view|edit|delete" for the Inode Manager menu. */
class InodeAccess
{
    public function handle(Request $request, Closure $next, string $verb = 'view')
    {
        abort_unless($request->user()?->allows('inode', $verb), 403, 'You do not have permission for this Inode Manager action.');

        return $next($request);
    }
}
