@extends('layout')

@section('content')
<h4 class="mb-3">Election Results</h4>
@forelse ($positions as $position => $list)
@php $total = $list->sum('votes_count'); @endphp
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
                <td>{{ $c->name }}</td>
                <td>{{ $c->party }}</td>
                <td>{{ $c->votes_count }}</td>
                <td>{{ $total ? round($c->votes_count / $total * 100) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@empty
<p>No candidates yet</p>
@endforelse
@endsection