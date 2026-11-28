<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;

class ElectionController extends Controller
{
    public function start()
    {
        $election = Election::current();

        if ($election->status !== 'setup') {
            return back();
        }

        $candidates = Candidate::all(['id', 'name', 'position', 'party']);

        if ($candidates->isEmpty()) {
            return back()->withErrors(['election' => 'Add at least one candidate first']);
        }

        $election->update(['status' => 'open', 'candidates' => $candidates->toArray()]);

        return back()->with('ok', 'Voting started');
    }

    public function end()
    {
        $election = Election::current();

        if ($election->status === 'open') {
            $election->update(['status' => 'closed']);
        }

        return back()->with('ok', 'Voting ended');
    }

    public function reset()
    {
        if (Election::current()->status === 'closed') {
            Election::create(['status' => 'setup']);
        }

        return back()->with('ok', 'New election ready. Update the candidates, then start voting.');
    }
}
