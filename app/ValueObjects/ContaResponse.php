<?php

namespace App\ValueObjects;

use JsonSerializable;

/**
 * Data Transfer Object (DTO) para resposta de operações de conta
 */
final class ContaResponse implements JsonSerializable
{
    private int $numero;
    private Money $saldo;

    public function __construct(int $numero, Money $saldo)
    {
        $this->numero = $numero;
        $this->saldo = $saldo;
    }

    /**
     * Cria uma instância a partir de um modelo Conta
     */
    public static function fromConta(\App\Models\Conta $conta): self
    {
        return new self(
            $conta->numero,
            Money::fromFloat((float) $conta->saldo)
        );
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getSaldo(): Money
    {
        return $this->saldo;
    }

    /**
     * Converte para array
     */
    public function toArray(): array
    {
        return [
            'conta' => $this->numero,
            'saldo' => $this->saldo->toFloat(),
        ];
    }

    /**
     * Serializa para JSON
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

