@extends('layout')

@section('content')
<h4 class="mb-3">Voters</h4>
<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($voters as $v)
        <tr>
            <td>{{ $voters->firstItem() + $loop->index }}</td>
            <td>{{ $v->name }}</td>
            <td>{{ $v->email }}</td>
            <td>
                @if ($status === 'open')
                <span class="badge bg-secondary">Locked</span>
                @else
                <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-warning" href="/voters/{{ $v->id }}/edit">Edit</a>
                    <form method="POST" action="/voters/{{ $v->id }}" onsubmit="return confirm('Delete this voter?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No voters yet</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $voters->links() }}
@endsection