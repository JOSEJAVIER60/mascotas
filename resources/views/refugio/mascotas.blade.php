<x-layouts::app :title="__('Mis Mascotas')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Mis mascotas
        </h2>

        @if (session('success'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="w-full overflow-x-auto rounded-lg border border-zinc-300 bg-white shadow-sm">
            <table class="w-full divide-y divide-zinc-200 text-sm text-left">
                <thead class="bg-zinc-800 text-white font-semibold">
                    <tr>
                        <th class="px-6 py-3">N.º</th>
                        <th class="px-6 py-3">Nombre</th>
                        <th class="px-6 py-3">Especie</th>
                        <th class="px-6 py-3">Estado</th>
                        <th class="px-6 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white text-zinc-800">
                    @forelse ($mascotas as $m)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-6 py-3">{{ $m->id }}</td>
                            <td class="px-6 py-3">{{ $m->nombre }}</td>
                            <td class="px-6 py-3">{{ $m->especie }}</td>
                            <td class="px-6 py-3 font-medium">{{ $m->estado }}</td>
                            <td class="px-6 py-3">
                                <form method="POST" action="{{ route('refugio.eliminar', $m) }}">
                                    @csrf
                                    <button type="submit" class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-zinc-500">
                                No hay mascotas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
