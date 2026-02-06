<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyTodoApp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow p-5 text-center" style="max-width: 500px;">
        <h1 class="mb-3">📝 MyTodoApp</h1>
        <p class="text-muted mb-4">
            Organize your tasks simply and efficiently.
        </p>

        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary w-100">
                Go to my To-Do List
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">
                Log in
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">
                Create an account
            </a>
        @endauth
    </div>
</div>

</body>
</html>
