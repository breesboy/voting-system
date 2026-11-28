<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\Election;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    private function rules()
    {
        return ['name' => 'required|max:100', 'position' => 'required|max:100', 'party' => 'required|max:100'];
    }

    public function index()
    {
        $election = Election::current();
        $candidates = Candidate::oldest()->paginate(5);
        $myVotes = Vote::where('election_id', $election->id)
            ->where('user_id', Auth::id())
            ->pluck('candidate_id', 'position');
        $status = $election->status;

        return view('candidates.index', compact('candidates', 'myVotes', 'status'));
    }
    public function create()
    {
        return view('candidates.form');
    }

    public function store(Request $request)
    {
        Candidate::create($request->validate($this->rules()));

        return redirect('/candidates')->with('ok', 'Candidate added');
    }

    public function edit(Candidate $candidate)
    {
        return view('candidates.form', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $candidate->update($request->validate($this->rules()));

        return redirect('/candidates')->with('ok', 'Candidate updated');
    }

    public function destroy(Candidate $candidate)
    {
        $candidate->delete();

        return back()->with('ok', 'Candidate deleted');
    }
}
