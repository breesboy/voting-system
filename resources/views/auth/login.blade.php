@extends('layout')

@section('content')
<div class="card mx-auto" style="max-width: 420px">
    <div class="card-body">
        <h4 class="mb-3">Login</h4>
        <form method="POST" action="/login">
            @csrf
            <input class="form-control mb-3" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
            <button class="btn btn-primary w-100">Login</button>
        </form>
        <p class="mt-3 mb-0 text-center">New voter? <a href="/register">Register here</a></p>
    </div>
</div>
@endsection