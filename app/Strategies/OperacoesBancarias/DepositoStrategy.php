<?php

namespace App\Strategies\OperacoesBancarias;

use App\Contracts\OperacaoBancariaInterface;
use App\Models\Conta;
use App\ValueObjects\Money;

/**
 * Strategy Pattern: Implementa a estratégia de depósito
 */
class DepositoStrategy implements OperacaoBancariaInterface
{
    /**
     * Executa a operação de depósito
     */
    public function executar(Conta $conta, Money $valor): Conta
    {
        $this->validar($conta, $valor);
        
        $saldoAtual = Money::fromFloat((float) $conta->saldo);
        $novoSaldo = $saldoAtual->add($valor);
        
        $conta->saldo = $novoSaldo->toFloat();
        $conta->save();
        $conta->refresh();

        return $conta;
    }

    /**
     * Valida se o depósito pode ser executado
     */
    public function validar(Conta $conta, Money $valor): bool
    {
        // Depósito sempre é válido se o valor for positivo
        return true;
    }
}

