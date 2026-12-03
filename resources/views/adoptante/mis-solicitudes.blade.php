<x-layouts::app :title="__('Seguimiento de Adopción')">
    <div class="p-6 space-y-8">
        <!-- Seguimiento paso a paso del proceso -->
        <div class="rounded-lg border border-zinc-300 bg-white p-5 shadow-sm space-y-3">
            <h2 class="font-semibold text-xl text-zinc-900">Seguimiento del proceso de adopción</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="rounded-lg border p-3 {{ count($filas) > 0 ? 'border-green-400 bg-green-50 text-green-900' : 'border-zinc-200 bg-zinc-50 text-zinc-500' }}">
                    <strong>1. Solicitud enviada:</strong> {{ count($filas) > 0 ? 'Completado' : 'Pendiente' }}
                </div>
                <div class="rounded-lg border p-3 {{ count($visitas) > 0 ? 'border-green-400 bg-green-50 text-green-900' : 'border-zinc-200 bg-zinc-50 text-zinc-500' }}">
                    <strong>2. Entrevista / Visita:</strong> {{ count($visitas) > 0 ? 'Programada' : 'En espera' }}
                </div>
                @php $aprobada = collect($filas)->contains(fn($f) => ($f[3] ?? '') === 'Aprobada'); @endphp
                <div class="rounded-lg border p-3 {{ $aprobada ? 'border-green-400 bg-green-50 text-green-900' : 'border-zinc-200 bg-zinc-50 text-zinc-500' }}">
                    <strong>3. Resolución final:</strong> {{ $aprobada ? 'Adopción Aprobada' : 'En evaluación' }}
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="font-semibold text-lg text-zinc-900">Detalle de mis solicitudes</h3>
            <x-tabla :columnas="['N.º', 'Mascota', 'Vivienda', 'Estado']" :filas="$filas" />
        </div>

        <div class="space-y-4">
            <h3 class="font-semibold text-lg text-zinc-900">Notificaciones: Visitas y entrevistas programadas</h3>
            @if (count($visitas) > 0)
                <div class="rounded-lg border border-blue-300 bg-blue-50 p-4 text-sm font-medium text-blue-800">
                    Tienes {{ count($visitas) }} cita(s) programada(s) por el administrador para continuar tu proceso de adopción.
                </div>
            @endif
            <x-tabla :columnas="['N.º', 'Fecha', 'Hora', 'Tipo', 'Lugar']" :filas="$visitas" />
        </div>
    </div>
</x-layouts::app>
