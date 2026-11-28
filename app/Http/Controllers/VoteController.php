<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    public function store(Candidate $candidate)
    {
        $user = Auth::user();

        abort_unless($user->role === 'voter', 403);

        $already = Vote::where('user_id', $user->id)->where('position', $candidate->position)->exists();

        if ($already) {
            return back()->withErrors(['vote' => 'You have already voted for ' . $candidate->position]);
        }

        Vote::create([
            'user_id' => $user->id,
            'candidate_id' => $candidate->id,
            'position' => $candidate->position,
        ]);

        return back()->with('ok', 'Your vote has been recorded');
    }

    public function results()
    {
        $positions = Candidate::withCount('votes')->orderByDesc('votes_count')->get()->groupBy('position');

        return view('results', compact('positions'));
    }
}
