<?php

namespace Tests\Unit;

use App\Models\Conta;
use App\Services\ContaService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use GraphQL\Error\Error;
use Tests\TestCase;

class ContaServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ContaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ContaService();
    }

    public function test_buscar_conta_existente(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 100.00,
        ]);

        $resultado = $this->service->buscarConta(54321);

        $this->assertEquals($conta->id, $resultado->id);
        $this->assertEquals(54321, $resultado->numero);
    }

    public function test_buscar_conta_inexistente_lanca_excecao(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->service->buscarConta(99999);
    }

    public function test_sacar_valor_valido(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);

        $resultado = $this->service->sacar(54321, 140.00);

        $this->assertEquals(20.00, $resultado->saldo);
        $this->assertEquals(54321, $resultado->numero);
    }

    public function test_sacar_valor_maior_que_saldo_lanca_excecao(): void
    {
        Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);

        $this->expectException(Error::class);
        $this->expectExceptionMessage('Saldo insuficiente.');

        $this->service->sacar(54321, 30000.00);
    }

    public function test_depositar_valor(): void
    {
        $conta = Conta::create([
            'numero' => 54321,
            'saldo' => 20.00,
        ]);

        $resultado = $this->service->depositar(54321, 200.00);

        $this->assertEquals(220.00, $resultado->saldo);
        $this->assertEquals(54321, $resultado->numero);
    }

    public function test_obter_saldo(): void
    {
        Conta::create([
            'numero' => 54321,
            'saldo' => 220.50,
        ]);

        $saldo = $this->service->obterSaldo(54321);

        $this->assertEquals(220.50, $saldo);
    }

    public function test_obter_saldo_conta_inexistente_lanca_excecao(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->service->obterSaldo(99999);
    }
}

