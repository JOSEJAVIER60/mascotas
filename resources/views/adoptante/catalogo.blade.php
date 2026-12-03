<x-layouts::app :title="__('Catálogo de Mascotas')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Catálogo de mascotas disponibles
        </h2>

        @if (session('success'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filtros ordenados en 4 columnas -->
        <form method="GET" action="{{ route('adoptante.catalogo') }}" style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem;" class="rounded-lg border border-zinc-300 bg-white p-4 shadow-sm">
            <div>
                <label class="block text-xs font-medium text-zinc-700">Especie</label>
                <select name="especie" class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900">
                    <option value="">Todas</option>
                    <option value="Perro" @selected(request('especie') === 'Perro')>Perro</option>
                    <option value="Gato" @selected(request('especie') === 'Gato')>Gato</option>
                    <option value="Otro" @selected(request('especie') === 'Otro')>Otro</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-700">Raza</label>
                <input type="text" name="raza" value="{{ request('raza') }}" placeholder="Ej. Chihuahua..." class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900" />
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-700">Edad máxima (meses)</label>
                <input type="number" name="edad" value="{{ request('edad') }}" placeholder="Ej. 12" class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900" />
            </div>
            <div class="flex items-end gap-2">
                <flux:button type="submit" variant="primary" class="w-full">Filtrar</flux:button>
                <a href="{{ route('adoptante.catalogo') }}" class="rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-700 hover:bg-zinc-100">Limpiar</a>
            </div>
        </form>

        <!-- Cuadrícula de tarjetas en 3 columnas -->
        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.5rem;">
            @forelse ($mascotas as $m)
                <div class="overflow-hidden rounded-xl border border-zinc-300 bg-white shadow-sm flex flex-col justify-between">
                    <div>
                        @if ($m->foto)
                            <img src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nombre }}" style="height: 240px; width: 100%; object-fit: cover; object-position: center 20%;" />
                        @else
                            <div style="height: 240px;" class="flex w-full items-center justify-center bg-zinc-100 text-sm text-zinc-500">
                                Sin fotografía registrada
                            </div>
                        @endif

                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-zinc-900">{{ $m->nombre }}</h3>
                                <span class="rounded-full bg-zinc-800 px-2.5 py-0.5 text-xs font-medium text-white">{{ $m->especie }}</span>
                            </div>

                            <div class="flex flex-wrap gap-2 pt-1 text-xs text-zinc-700">
                                <span class="rounded bg-zinc-100 px-2 py-1 border border-zinc-200"><strong>Sexo:</strong> {{ $m->sexo }}</span>
                                <span class="rounded bg-zinc-100 px-2 py-1 border border-zinc-200"><strong>Raza:</strong> {{ $m->raza }}</span>
                                <span class="rounded bg-zinc-100 px-2 py-1 border border-zinc-200"><strong>Edad:</strong> {{ $m->edad }} meses</span>
                            </div>

                            <p class="text-sm text-zinc-700 pt-1"><strong>Carácter:</strong> {{ $m->caracter }}</p>
                            <p class="text-sm text-zinc-700"><strong>Requisitos:</strong> {{ $m->requisitos }}</p>
                        </div>
                    </div>

                    <div class="border-t border-zinc-200 p-4 bg-zinc-50">
                        <a href="{{ route('adoptante.solicitud') }}" style="background-color: #18181b; color: #ffffff;" class="block w-full rounded-lg px-4 py-2 text-center text-sm font-semibold hover:opacity-90">
                            Solicitar adopción
                        </a>
                    </div>
                </div>
            @empty
                <div style="grid-column: span 3;" class="rounded-lg border border-zinc-300 bg-white p-8 text-center text-zinc-500">
                    No se encontraron mascotas con los filtros seleccionados.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts::app>
