<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Catálogo de mascotas</h2></x-slot>
    <div class="p-6"><x-tabla :columnas="['Nombre','Especie','Raza','Edad']" :filas="$filas" /></div>
</x-app-layout>
