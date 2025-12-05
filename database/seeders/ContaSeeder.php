<?php

namespace Database\Seeders;

use App\Models\Conta;
use Illuminate\Database\Seeder;

class ContaSeeder extends Seeder
{
    public function run(): void
    {
        // Criar conta de exemplo com saldo inicial
        Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);
    }
}

