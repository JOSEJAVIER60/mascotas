<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Mis mascotas</h2></x-slot>
    <div class="p-6"><x-tabla :columnas="['N.º','Nombre','Especie','Estado']" :filas="$filas" /></div>
</x-app-layout>