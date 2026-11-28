@extends('layout')

@section('content')
<h4 class="mb-3">Candidates</h4>
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <span>Voting status: <strong>{{ ucfirst($status) }}</strong></span>
    @if (auth()->user()->role === 'admin')
    <div>
        @if ($status === 'setup')
        <form method="POST" action="/election/start">@csrf
            <button class="btn btn-sm btn-success">Start Voting</button>
        </form>
        @elseif ($status === 'open')
        <form method="POST" action="/election/end" onsubmit="return confirm('End voting now?')">@csrf
            <button class="btn btn-sm btn-danger">End Voting</button>
        </form>
        @else
        <form method="POST" action="/election/reset" onsubmit="return confirm('Start a new election? The old results are kept.')">@csrf
            <button class="btn btn-sm btn-primary">Start New Election</button>
        </form>
        @endif
    </div>
    @endif
</div>
<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Position</th>
            <th>Party</th>
            @if (auth()->user()->role === 'admin') <th>Actions</th> @endif
            @if (auth()->user()->role === 'voter') <th>Vote</th> @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($candidates as $c)
        <tr>
            <td>{{ $candidates->firstItem() + $loop->index }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->position }}</td>
            <td>{{ $c->party }}</td>
            @if (auth()->user()->role === 'admin')
            <td>
                @if ($status === 'open')
                <span class="badge bg-secondary">Locked</span>
                @else
                <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-warning" href="/candidates/{{ $c->id }}/edit">Edit</a>
                    <form method="POST" action="/candidates/{{ $c->id }}" onsubmit="return confirm('Delete this candidate?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
                @endif
            </td>
            @endif
            @if (auth()->user()->role === 'voter')
            <td>
                @php $voted = $myVotes[$c->position] ?? null; @endphp
                @if ($voted == $c->id)
                <span class="badge bg-success">Your vote</span>
                @elseif (!$voted && $status === 'open')
                <form method="POST" action="/candidates/{{ $c->id }}/vote" onsubmit="return confirm('Submit your vote? You cannot change it.')">
                    @csrf
                    <button class="btn btn-sm btn-success">Vote</button>
                </form>
                @endif
            </td>
            @endif
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No candidates yet</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $candidates->links() }}
@endsection