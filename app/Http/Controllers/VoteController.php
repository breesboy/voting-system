<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    public function store(Candidate $candidate)
    {
        $user = Auth::user();
        $election = Election::current();

        abort_unless($user->role === 'voter', 403);

        if ($election->status !== 'open') {
            return back()->withErrors(['vote' => 'Voting is not open']);
        }

        abort_unless(collect($election->candidates)->contains('id', $candidate->id), 404);

        $already = Vote::where('election_id', $election->id)
            ->where('user_id', $user->id)
            ->where('position', $candidate->position)
            ->exists();

        if ($already) {
            return back()->withErrors(['vote' => 'You have already voted for ' . $candidate->position]);
        }

        Vote::create([
            'election_id' => $election->id,
            'user_id' => $user->id,
            'candidate_id' => $candidate->id,
            'position' => $candidate->position,
        ]);

        return back()->with('ok', 'Your vote has been recorded');
    }
}
