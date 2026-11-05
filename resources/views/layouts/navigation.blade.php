@if (auth()->user()->rol === 'admin')
    <x-nav-link href="/admin/solicitudes">Solicitudes</x-nav-link>
    <x-nav-link href="/admin/visita">Programar visita</x-nav-link>
@endif
@if (auth()->user()->rol === 'adoptante')
    <x-nav-link href="/adoptante/catalogo">Catálogo</x-nav-link>
    <x-nav-link href="/adoptante/solicitud">Solicitar adopción</x-nav-link>
@endif
@if (auth()->user()->rol === 'refugio')
    <x-nav-link href="/refugio/mascotas">Mis mascotas</x-nav-link>
    <x-nav-link href="/refugio/registrar">Registrar mascota</x-nav-link>
@endif