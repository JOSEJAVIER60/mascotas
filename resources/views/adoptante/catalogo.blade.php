<x-layouts::app :title="__('Catálogo de Mascotas')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Catálogo de mascotas
        </h2>

        <x-tabla :columnas="['Nombre', 'Especie', 'Raza', 'Edad']" :filas="$filas" />
    </div>
</x-layouts::app>
