@extends('layout')

@section('content')
<div class="card mx-auto" style="max-width: 420px">
    <div class="card-body">
        <h4 class="mb-3">Voter Registration</h4>
        <form method="POST" action="/register">
            @csrf
            <input class="form-control mb-3" name="name" placeholder="Full name" value="{{ old('name') }}" required>
            <input class="form-control mb-3" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
            <input class="form-control mb-3" type="password" name="password_confirmation" placeholder="Confirm password" required>
            <button class="btn btn-success w-100">Register</button>
        </form>
        <p class="mt-3 mb-0 text-center">Already registered? <a href="/login">Login</a></p>
    </div>
</div>
@endsection