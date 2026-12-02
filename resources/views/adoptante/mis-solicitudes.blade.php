<x-layouts::app :title="__('Mis Solicitudes')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Mis solicitudes de adopción
        </h2>

        <x-tabla :columnas="['N.º', 'Mascota', 'Vivienda', 'Estado']" :filas="$filas" />
    </div>
</x-layouts::app>
