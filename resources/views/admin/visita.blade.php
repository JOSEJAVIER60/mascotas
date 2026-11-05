<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Programar visita o entrevista</h2></x-slot>
    <form method="POST" action="#" class="p-6 max-w-xl">
        @csrf
        <x-campo name="fecha" label="Fecha" type="date" />
        <x-campo name="hora" label="Hora" type="time" />
        <x-campo name="tipo" label="Tipo" :options="['Visita','Entrevista']" />
        <x-campo name="lugar" label="Lugar" />
        <x-primary-button>Programar</x-primary-button>
    </form>
</x-app-layout>