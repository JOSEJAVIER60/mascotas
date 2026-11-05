<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Registrar mascota</h2></x-slot>
    <form method="POST" action="#" class="p-6 max-w-xl">
        @csrf
        <x-campo name="nombre" label="Nombre" />
        <x-campo name="especie" label="Especie" :options="['Perro','Gato','Otro']" />
        <x-campo name="raza" label="Raza" />
        <x-campo name="edad" label="Edad (meses)" type="number" />
        <x-campo name="caracter" label="Descripción del carácter" type="textarea" />
        <x-campo name="requisitos" label="Requisitos de adopción" type="textarea" />
        <x-primary-button>Registrar</x-primary-button>
    </form>
</x-app-layout>