@extends('layout')

@section('content')
<h4 class="mb-3">
    Election #{{ $election->id }} Results
    <span class="badge bg-secondary">{{ ucfirst($election->status) }}</span>
</h4>

@forelse ($positions as $position => $list)
@php $total = $list->sum('votes'); @endphp
<div class="card mb-3">
    <div class="card-header fw-bold">{{ $position }}</div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Candidate</th>
                <th>Party</th>
                <th>Votes</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($list as $c)
            <tr>
                <td>{{ $c['name'] }}</td>
                <td>{{ $c['party'] }}</td>
                <td>{{ $c['votes'] }}</td>
                <td>{{ $total ? round($c['votes'] / $total * 100) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@empty
<p>Voting has not started yet.</p>
@endforelse

<a class="btn btn-secondary" href="/elections">Past Elections</a>
@endsection