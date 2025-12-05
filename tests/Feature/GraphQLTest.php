<?php

namespace Tests\Feature;

use App\Models\Conta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GraphQLTest extends TestCase
{
    use RefreshDatabase;

    public function test_query_saldo_retorna_saldo_correto(): void
    {
        Conta::create([
            'numero' => 54321,
            'saldo' => 220.00,
        ]);

        $response = $this->postJson('/graphql', [
            'query' => '
                query {
                    saldo(conta: 54321)
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'saldo' => 220.0,
            ],
        ]);
    }

    public function test_mutation_sacar_com_valor_valido(): void
    {
        Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);

        $response = $this->postJson('/graphql', [
            'query' => '
                mutation {
                    sacar(conta: 54321, valor: 140) {
                        conta
                        saldo
                    }
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'sacar' => [
                    'conta' => 54321,
                    'saldo' => 20.0,
                ],
            ],
        ]);

        $conta = Conta::where('numero', 54321)->first();
        $this->assertEquals(20.00, $conta->saldo);
    }

    public function test_mutation_sacar_com_saldo_insuficiente(): void
    {
        Conta::create([
            'numero' => 54321,
            'saldo' => 160.00,
        ]);

        $response = $this->postJson('/graphql', [
            'query' => '
                mutation {
                    sacar(conta: 54321, valor: 30000) {
                        conta
                        saldo
                    }
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'errors' => [
                '*' => [
                    'message',
                ],
            ],
        ]);

        $errors = $response->json('errors');
        $this->assertStringContainsString('Saldo insuficiente', $errors[0]['message']);
    }

    public function test_mutation_depositar(): void
    {
        Conta::create([
            'numero' => 54321,
            'saldo' => 20.00,
        ]);

        $response = $this->postJson('/graphql', [
            'query' => '
                mutation {
                    depositar(conta: 54321, valor: 200) {
                        conta
                        saldo
                    }
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'depositar' => [
                    'conta' => 54321,
                    'saldo' => 220.0,
                ],
            ],
        ]);

        $conta = Conta::where('numero', 54321)->first();
        $this->assertEquals(220.00, $conta->saldo);
    }

    public function test_mutation_sacar_conta_inexistente(): void
    {
        $response = $this->postJson('/graphql', [
            'query' => '
                mutation {
                    sacar(conta: 99999, valor: 100) {
                        conta
                        saldo
                    }
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'errors',
        ]);
    }

    public function test_mutation_depositar_conta_inexistente(): void
    {
        $response = $this->postJson('/graphql', [
            'query' => '
                mutation {
                    depositar(conta: 99999, valor: 100) {
                        conta
                        saldo
                    }
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'errors',
        ]);
    }

    public function test_query_saldo_conta_inexistente(): void
    {
        $response = $this->postJson('/graphql', [
            'query' => '
                query {
                    saldo(conta: 99999)
                }
            ',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'errors',
        ]);
    }
}

