<?php

namespace App\Strategies\OperacoesBancarias;

use App\Contracts\OperacaoBancariaInterface;
use App\Models\Conta;
use App\ValueObjects\Money;
use App\Exceptions\SaldoInsuficienteException;

/**
 * Strategy Pattern: Implementa a estratégia de saque
 */
class SaqueStrategy implements OperacaoBancariaInterface
{
    /**
     * Executa a operação de saque
     */
    public function executar(Conta $conta, Money $valor): Conta
    {
        $this->validar($conta, $valor);
        
        $saldoAtual = Money::fromFloat((float) $conta->saldo);
        $novoSaldo = $saldoAtual->subtract($valor);
        
        $conta->saldo = $novoSaldo->toFloat();
        $conta->save();
        $conta->refresh();

        return $conta;
    }

    /**
     * Valida se o saque pode ser executado
     */
    public function validar(Conta $conta, Money $valor): bool
    {
        $saldoAtual = Money::fromFloat((float) $conta->saldo);
        
        if (!$saldoAtual->greaterThanOrEqual($valor)) {
            throw new SaldoInsuficienteException($saldoAtual, $valor);
        }

        return true;
    }
}

