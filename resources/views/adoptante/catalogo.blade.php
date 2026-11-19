<x-layouts::app :title="__('Catálogo de Mascotas')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Catálogo de mascotas
        </h2>
        @if (session('success'))
        <div class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm font-medium text-green-800">
           {{ session('success') }}
        </div>
         @endif
         
        <x-tabla :columnas="['Nombre', 'Especie', 'Raza', 'Edad']" :filas="$filas" />
    </div>
</x-layouts::app>
