<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $usuarios = [
        ['Administrador', 'admin@petadopt.test', 'admin'],
        ['Ana Adoptante', 'adoptante@petadopt.test', 'adoptante'],
        ['Refugio Huellitas', 'refugio@petadopt.test', 'refugio'],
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