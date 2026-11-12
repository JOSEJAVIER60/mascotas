<x-layouts::app :title="__('Mis Mascotas')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Mis mascotas
        </h2>

        <x-tabla :columnas="['N.º', 'Nombre', 'Especie', 'Estado']" :filas="$filas" />
    </div>
</x-layouts::app>
