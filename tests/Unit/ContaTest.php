<?php

namespace Tests\Unit;

use App\Models\Conta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContaTest extends TestCase
{
    use RefreshDatabase;

    public function test_conta_pode_sacar_valor_valido(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);

        $resultado = $conta->sacar(140.00);

        $this->assertTrue($resultado);
        $this->assertEquals(20.00, $conta->fresh()->saldo);
    }

    public function test_conta_nao_pode_sacar_valor_maior_que_saldo(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);

        $resultado = $conta->sacar(30000.00);

        $this->assertFalse($resultado);
        $this->assertEquals(160.00, $conta->fresh()->saldo);
    }

    public function test_conta_pode_depositar_valor(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 20.00,
        ]);

        $resultado = $conta->depositar(200.00);

        $this->assertTrue($resultado);
        $this->assertEquals(220.00, $conta->fresh()->saldo);
    }

    public function test_conta_verifica_saldo_suficiente(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 100.00,
        ]);

        $this->assertTrue($conta->temSaldoSuficiente(50.00));
        $this->assertTrue($conta->temSaldoSuficiente(100.00));
        $this->assertFalse($conta->temSaldoSuficiente(150.00));
    }

    public function test_conta_mantem_precisao_decimal(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 100.50,
        ]);

        $conta->sacar(50.25);

        $this->assertEquals(50.25, $conta->fresh()->saldo);
    }
}

