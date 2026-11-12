<x-layouts::app :title="__('Solicitud de Adopción')">
    <div class="p-6 max-w-xl space-y-6">
        <h2 class="font-semibold text-xl text-zinc-900">
            Solicitud de adopción
        </h2>

        <form method="POST" action="#" class="space-y-4 rounded-lg border border-zinc-300 bg-white p-6 shadow-sm">
            @csrf

            <x-campo name="mascota" label="Mascota" :options="['Luna', 'Mina']" />
            <x-campo name="motivo" label="Motivo de adopción" type="textarea" />
            <x-campo name="vivienda" label="Tipo de vivienda" :options="['Casa', 'Departamento']" />

            <div class="pt-2">
                <flux:button type="submit" variant="primary">
                    Enviar solicitud
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>
