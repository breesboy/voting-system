<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Election;
use Illuminate\Http\Request;


class VoterController extends Controller
{
    public function index()
    {
        $voters = User::where('role', 'voter')->oldest()->paginate(5);
        $status = Election::current()->status;

        return view('voters.index', compact('voters', 'status'));
    }
    public function edit(User $voter)
    {
        abort_unless($voter->role === 'voter', 404);

        return view('voters.form', compact('voter'));
    }

    public function update(Request $request, User $voter)
    {
        abort_unless($voter->role === 'voter', 404);

        $voter->update($request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $voter->id,
        ]));

        return redirect('/voters')->with('ok', 'Voter updated');
    }

    public function destroy(User $voter)
    {
        abort_unless($voter->role === 'voter', 404);
        $voter->delete();

        return back()->with('ok', 'Voter deleted');
    }
}
