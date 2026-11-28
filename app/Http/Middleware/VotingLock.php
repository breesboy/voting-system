<?php

namespace App\Http\Middleware;

use App\Models\Election;
use Closure;
use Illuminate\Http\Request;

class VotingLock
{
    public function handle(Request $request, Closure $next)
    {
        if (Election::current()->status === 'open') {
            return back()->withErrors(['lock' => 'Changes are locked while voting is open.']);
        }

        return $next($request);
    }
}
