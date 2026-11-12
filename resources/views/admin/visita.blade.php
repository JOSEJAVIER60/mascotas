<x-layouts::app :title="__('Programar Visita')">
    <div class="p-6 max-w-xl space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Programar visita o entrevista
        </h2>

        <form method="POST" action="{{ route('admin.guardarVisita') }}" class="space-y-4 rounded-lg border border-zinc-300 bg-white p-6 shadow-sm">
            @csrf

            <x-campo name="fecha" label="Fecha" type="date" />
            <x-campo name="hora" label="Hora" type="time" />
            <x-campo name="tipo" label="Tipo" :options="['Visita', 'Entrevista']" />
            <x-campo name="lugar" label="Lugar" />

            <div class="pt-2">
                <flux:button type="submit" variant="primary">
                    Programar
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
