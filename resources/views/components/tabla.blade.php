@props(['columnas' => [], 'filas' => []])

<div class="w-full overflow-x-auto rounded-lg border border-zinc-300 bg-white shadow-sm">
    <table class="w-full divide-y divide-zinc-200 text-sm text-left">
        <thead class="bg-zinc-800 text-white font-semibold">
            <tr>
                @foreach ($columnas as $columna)
                    <th class="px-6 py-3">{{ $columna }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-200 bg-white text-zinc-800">
            @forelse ($filas as $fila)
                <tr class="hover:bg-zinc-50">
                    @foreach ($fila as $celda)
                        <td class="px-6 py-3">{{ $celda }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columnas) }}" class="px-6 py-6 text-center text-zinc-500">
                        No hay registros disponibles.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
