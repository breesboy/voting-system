<?php

namespace App\Http\Middleware;

use App\Models\Election;
use Closure;
use Illuminate\Http\Request;

class VotingLock
{
    public function handle(Request $request, Closure $next)
    {
        if (Election::current()->status !== 'setup') {
            return redirect('/candidates')->withErrors(['lock' => 'Candidates can only be changed before voting starts.']);
        }

        return $next($request);
    }
}
