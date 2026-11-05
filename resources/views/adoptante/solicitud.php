<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Solicitud de adopción</h2></x-slot>
    <form method="POST" action="#" class="p-6 max-w-xl">
        @csrf
        <x-campo name="mascota" label="Mascota" :options="['Luna','Mina']" />
        <x-campo name="motivo" label="Motivo de adopción" type="textarea" />
        <x-campo name="vivienda" label="Tipo de vivienda" :options="['Casa','Departamento']" />
        <x-primary-button>Enviar solicitud</x-primary-button>
    </form>
</x-app-layout>