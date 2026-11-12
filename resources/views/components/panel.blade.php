<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PetAdopt</title>
    <link rel="stylesheet" href="{{ asset('css/branding.css') }}">
</head>
<body>
    <nav class="menu">
        <strong>PetAdopt</strong>
        <a href="/dashboard">Inicio</a>
        @if (auth()->user()->rol === 'admin')
            <a href="/admin/solicitudes">Solicitudes</a>
            <a href="/admin/visita">Programar visita</a>
        @endif
        @if (auth()->user()->rol === 'adoptante')
            <a href="/adoptante/catalogo">Catálogo</a>
            <a href="/adoptante/solicitud">Solicitar adopción</a>
        @endif
        @if (auth()->user()->rol === 'refugio')
            <a href="/refugio/mascotas">Mis mascotas</a>
            <a href="/refugio/registrar">Registrar mascota</a>
        @endif
        <span class="sep"></span>
        <span>{{ auth()->user()->name }} ({{ auth()->user()->rol }})</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </nav>
    <main class="contenido">
        {{ $header ?? '' }}
        {{ $slot }}
    </main>
</body>
</html>