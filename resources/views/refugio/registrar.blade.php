<x-layouts::app :title="__('Registrar Mascota')">
    <div class="p-6 max-w-xl space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Registrar mascota
        </h2>

        <form method="POST" action="{{ route('refugio.guardar') }}" enctype="multipart/form-data" class="space-y-4 rounded-lg border border-zinc-300 bg-white p-6 shadow-sm">
            @csrf

            <x-campo name="nombre" label="Nombre" />
            <x-campo name="especie" label="Especie" :options="['Perro', 'Gato', 'Otro']" />
            <x-campo name="sexo" label="Sexo" :options="['Macho', 'Hembra']" />
            <x-campo name="raza" label="Raza" />
            <x-campo name="edad" label="Edad (meses)" type="number" />
            <x-campo name="caracter" label="Descripción del carácter" type="textarea" />
            <x-campo name="requisitos" label="Requisitos de adopción" type="textarea" />

            <div class="space-y-1.5">
                <label for="foto" class="block text-sm font-medium text-zinc-800">Fotografía de la mascota</label>
                <input id="foto" name="foto" type="file" accept="image/*" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900" />
            </div>

            <div class="pt-2">
                <flux:button type="submit" variant="primary">
                    Registrar
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
