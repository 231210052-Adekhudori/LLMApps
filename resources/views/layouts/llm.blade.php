<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
</head>
<body class="layout-top-nav">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-dark navbar-primary">
        <div class="container">
            <span class="navbar-brand">LLMApps</span>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="{{ route('personas.index') }}">Persona</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/chat') }}">Chat</a></li>
            </ul>
        </div>
    </nav>
    <div class="content-wrapper">
        <div class="container pt-3">
            <h3>@yield('title')</h3>
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
