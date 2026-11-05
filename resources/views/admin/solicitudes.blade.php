<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Solicitudes de adopción</h2></x-slot>
    <div class="p-6"><x-tabla :columnas="['N.º','Adoptante','Mascota','Estado']" :filas="$filas" /></div>
</x-app-layout>