@extends('layout')

@section('content')
<h4 class="mb-3">Candidates</h4>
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
            <td class="d-flex gap-2">
                <a class="btn btn-sm btn-warning" href="/candidates/{{ $c->id }}/edit">Edit</a>
                <form method="POST" action="/candidates/{{ $c->id }}" onsubmit="return confirm('Delete this candidate?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
            @endif
            @if (auth()->user()->role === 'voter')
            <td>
                @php $voted = $myVotes[$c->position] ?? null; @endphp
                @if ($voted == $c->id)
                <span class="badge bg-success">Your vote</span>
                @elseif (!$voted)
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