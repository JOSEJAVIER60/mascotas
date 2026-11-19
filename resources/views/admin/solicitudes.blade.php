<x-layouts::app :title="__('Solicitudes de Adopción')">
    <div class="p-6 space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Solicitudes de adopción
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
                        <th class="px-6 py-3">Adoptante</th>
                        <th class="px-6 py-3">Mascota</th>
                        <th class="px-6 py-3">Motivo</th>
                        <th class="px-6 py-3">Estado</th>
                        <th class="px-6 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white text-zinc-800">
                    @forelse ($solicitudes as $s)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-6 py-3">{{ $s->id }}</td>
                            <td class="px-6 py-3">{{ $s->user->name }}</td>
                            <td class="px-6 py-3">{{ $s->mascota }}</td>
                            <td class="px-6 py-3">{{ $s->motivo }}</td>
                            <td class="px-6 py-3 font-medium">{{ $s->estado }}</td>
                            <td class="px-6 py-3 flex gap-2">
                                @if ($s->estado === 'Pendiente')
                                    <form method="POST" action="{{ route('admin.aprobar', $s) }}">
                                        @csrf
                                        <button type="submit" class="rounded bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                                            Aprobar
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.rechazar', $s) }}">
                                        @csrf
                                        <button type="submit" class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
                                            Rechazar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-zinc-500">Procesada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-zinc-500">
                                No hay solicitudes registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
