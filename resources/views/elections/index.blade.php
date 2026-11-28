@extends('layout')

@section('content')
<h4 class="mb-3">Elections</h4>
<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Election</th>
            <th>Status</th>
            <th>Date</th>
            <th>Results</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($elections as $e)
        <tr>
            <td>Election #{{ $e->id }}</td>
            <td>{{ ucfirst($e->status) }}</td>
            <td>{{ $e->created_at->format('d M Y') }}</td>
            <td><a class="btn btn-sm btn-primary" href="/elections/{{ $e->id }}">View</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No elections yet</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $elections->links() }}
@endsection