<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAIN MENU</title>
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
</head>
<body>
@php include public_path('access/navbar.html'); @endphp
    <div class="container">
    <aside class="sidebar">
@php include public_path('access/sidebar.html'); @endphp
    </aside>
    <main class="content">
    <h1>SELAMAT DATANG</h1>
    </main>
@php include public_path('access/footer.html'); @endphp
</body>
