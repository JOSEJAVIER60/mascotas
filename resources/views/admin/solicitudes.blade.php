<x-layouts::app :title="__('Solicitudes de Adopción')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Solicitudes de adopción
        </h2>

        <x-tabla :columnas="['N.º', 'Adoptante', 'Mascota', 'Estado']" :filas="$filas" />
    </div>
</x-layouts::app>
