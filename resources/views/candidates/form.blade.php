@extends('layout')

@section('content')
<div class="card mx-auto" style="max-width: 480px">
    <div class="card-body">
        <h4 class="mb-3">{{ isset($candidate) ? 'Edit' : 'Add' }} Candidate</h4>
        <form method="POST" action="{{ isset($candidate) ? '/candidates/'.$candidate->id : '/candidates' }}">
            @csrf
            @isset($candidate) @method('PUT') @endisset
            <input class="form-control mb-3" name="name" placeholder="Name" value="{{ old('name', $candidate->name ?? '') }}" required>
            <input class="form-control mb-3" name="position" placeholder="Position" value="{{ old('position', $candidate->position ?? '') }}" required>
            <input class="form-control mb-3" name="party" placeholder="Party" value="{{ old('party', $candidate->party ?? '') }}" required>
            <button class="btn btn-primary">Save</button>
            <a class="btn btn-secondary" href="/candidates">Cancel</a>
        </form>
    </div>
</div>
@endsection