@extends('layout')

@section('content')
<div class="card mx-auto" style="max-width: 420px">
    <div class="card-body">
        <h4 class="mb-3">Change Password</h4>
        <form method="POST" action="/password">
            @csrf
            <input class="form-control mb-3" type="password" name="current_password" placeholder="Current password" required>
            <input class="form-control mb-3" type="password" name="password" placeholder="New password" required>
            <input class="form-control mb-3" type="password" name="password_confirmation" placeholder="Confirm new password" required>
            <button class="btn btn-primary w-100">Change Password</button>
        </form>
    </div>
</div>
@endsection