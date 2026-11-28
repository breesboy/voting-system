@extends('layout')

@section('content')
<div class="card mx-auto" style="max-width: 480px">
    <div class="card-body">
        <h4 class="mb-3">Edit Voter</h4>
        <form method="POST" action="/voters/{{ $voter->id }}">
            @csrf @method('PUT')
            <input class="form-control mb-3" name="name" placeholder="Name" value="{{ old('name', $voter->name) }}" required>
            <input class="form-control mb-3" type="email" name="email" placeholder="Email" value="{{ old('email', $voter->email) }}" required>
            <button class="btn btn-primary">Save</button>
            <a class="btn btn-secondary" href="/voters">Cancel</a>
        </form>
    </div>
</div>
@endsection