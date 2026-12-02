<x-layouts::app :title="__('Mis Solicitudes y Visitas')">
    <div class="p-6 space-y-8">
        <div class="space-y-4">
            <h2 class="font-semibold text-xl text-zinc-900">
                Mis solicitudes de adopción
            </h2>
            <x-tabla :columnas="['N.º', 'Mascota', 'Vivienda', 'Estado']" :filas="$filas" />
        </div>

        <div class="space-y-4">
            <h2 class="font-semibold text-xl text-zinc-900">
                Notificaciones: Visitas y entrevistas programadas
            </h2>

            @if (count($visitas) > 0)
                <div class="rounded-lg border border-blue-300 bg-blue-50 p-4 text-sm font-medium text-blue-800">
                    Tienes {{ count($visitas) }} cita(s) programada(s) por el administrador para continuar tu proceso de adopción.
                </div>
            @endif

            <x-tabla :columnas="['N.º', 'Fecha', 'Hora', 'Tipo', 'Lugar']" :filas="$visitas" />
        </div>
    </div>
</x-layouts::app>
