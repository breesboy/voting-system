<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Online Voting</a>
            @auth
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-light" href="/candidates">Candidates</a>
                <a class="btn btn-sm btn-outline-light" href="/results">Results</a>
                <a class="btn btn-sm btn-outline-light" href="/elections">Past Elections</a>
                @if (auth()->user()->role === 'admin')
                <a class="btn btn-sm btn-outline-light" href="/candidates/create">Add Candidate</a>
                <a class="btn btn-sm btn-outline-light" href="/voters">Voters</a>
                @endif
                <a class="btn btn-sm btn-outline-light" href="/password">Change Password</a>
                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        @yield('content')
    </div>
</body>

</html>