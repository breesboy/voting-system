<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Vote;

class ResultController extends Controller
{
    private function build(Election $election)
    {
        $counts = Vote::where('election_id', $election->id)
            ->selectRaw('candidate_id, count(*) as total')
            ->groupBy('candidate_id')
            ->pluck('total', 'candidate_id');

        return collect($election->candidates ?? [])
            ->map(fn($c) => $c + ['votes' => $counts[$c['id']] ?? 0])
            ->sortByDesc('votes')
            ->groupBy('position');
    }

    public function current()
    {
        return $this->show(Election::current());
    }

    public function show(Election $election)
    {
        $positions = $this->build($election);

        return view('results', compact('election', 'positions'));
    }

    public function index()
    {
        $elections = Election::where('status', '!=', 'setup')->latest('id')->paginate(5);

        return view('elections.index', compact('elections'));
    }
}
