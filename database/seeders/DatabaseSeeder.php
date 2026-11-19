<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
{
    $usuarios = [
        ['Administrador', 'admin@petadopt', 'admin'],
        ['Ana Adoptante', 'adoptante@petadopt', 'adoptante'],
        ['Refugio Huellitas', 'refugio@petadopt', 'refugio'],
    ];
    foreach ($usuarios as [$nombre, $correo, $rol]) {
        User::create([
            'name' => $nombre,
            'email' => $correo,
            'password' => Hash::make('12345678'),
            'rol' => $rol,
        ]);
    }
}
}