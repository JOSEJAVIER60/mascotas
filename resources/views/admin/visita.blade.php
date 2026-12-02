<x-layouts::app :title="__('Programar Visita')">
    <div class="p-6 max-w-2xl space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Programar visita o entrevista
        </h2>

        @if (session('success'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.guardarVisita') }}" class="space-y-4 rounded-lg border border-zinc-300 bg-white p-6 shadow-sm">
            @csrf

            <div class="space-y-1.5">
                <label for="user_id" class="block text-sm font-medium text-zinc-800">Adoptante</label>
                <select id="user_id" name="user_id" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm">
                    @foreach ($adoptantes as $adoptante)
                        <option value="{{ $adoptante->id }}">{{ $adoptante->name }} ({{ $adoptante->email }})</option>
                    @endforeach
                </select>
            </div>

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

        <div class="pt-4 space-y-3">
            <h3 class="font-semibold text-lg text-zinc-900">Visitas y entrevistas programadas</h3>
            <x-tabla :columnas="['N.º', 'Adoptante', 'Fecha', 'Hora', 'Tipo', 'Lugar']" :filas="$filas" />
        </div>
    </div>
</x-layouts::app>
