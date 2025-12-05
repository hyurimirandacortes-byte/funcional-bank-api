<?php

namespace App\Exceptions;

use Exception;
use App\ValueObjects\Money;

class SaldoInsuficienteException extends Exception
{
    private Money $saldoAtual;
    private Money $valorSolicitado;

    public function __construct(
        Money $saldoAtual,
        Money $valorSolicitado,
        int $code = 400,
        ?\Throwable $previous = null
    ) {
        $this->saldoAtual = $saldoAtual;
        $this->valorSolicitado = $valorSolicitado;
        
        $message = sprintf(
            "Saldo insuficiente. Saldo atual: R$ %s, Valor solicitado: R$ %s",
            $saldoAtual,
            $valorSolicitado
        );
        
        parent::__construct($message, $code, $previous);
    }

    public function getSaldoAtual(): Money
    {
        return $this->saldoAtual;
    }

    public function getValorSolicitado(): Money
    {
        return $this->valorSolicitado;
    }
}

