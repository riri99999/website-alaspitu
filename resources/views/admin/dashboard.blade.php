<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin · Alas Pitu</title>
</head>
<body>
    <h1>Halo, {{ auth('admin')->user()->nama }}</h1>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
