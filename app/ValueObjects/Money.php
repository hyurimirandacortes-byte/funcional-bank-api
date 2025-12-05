<?php

namespace App\ValueObjects;

use InvalidArgumentException;

/**
 * Value Object para representar valores monetários
 * Garante imutabilidade e validação de valores monetários
 */
final class Money implements \JsonSerializable
{
    private float $amount;
    private int $decimals;

    public function __construct(float $amount, int $decimals = 2)
    {
        if ($amount < 0) {
            throw new InvalidArgumentException("Valor monetário não pode ser negativo.");
        }

        $this->amount = round($amount, $decimals);
        $this->decimals = $decimals;
    }

    /**
     * Cria uma instância de Money a partir de um float
     */
    public static function fromFloat(float $amount): self
    {
        return new self($amount);
    }

    /**
     * Cria uma instância de Money a partir de zero
     */
    public static function zero(): self
    {
        return new self(0.0);
    }

    /**
     * Retorna o valor como float
     */
    public function toFloat(): float
    {
        return $this->amount;
    }

    /**
     * Adiciona outro valor monetário
     */
    public function add(Money $other): self
    {
        return new self($this->amount + $other->amount, $this->decimals);
    }

    /**
     * Subtrai outro valor monetário
     */
    public function subtract(Money $other): self
    {
        $result = $this->amount - $other->amount;
        
        if ($result < 0) {
            throw new InvalidArgumentException("Resultado da subtração não pode ser negativo.");
        }

        return new self($result, $this->decimals);
    }

    /**
     * Compara se é maior ou igual a outro valor
     */
    public function greaterThanOrEqual(Money $other): bool
    {
        return $this->amount >= $other->amount;
    }

    /**
     * Compara se é maior que outro valor
     */
    public function greaterThan(Money $other): bool
    {
        return $this->amount > $other->amount;
    }

    /**
     * Compara se é igual a outro valor
     */
    public function equals(Money $other): bool
    {
        return abs($this->amount - $other->amount) < 0.01;
    }

    /**
     * Retorna o valor formatado como string
     */
    public function __toString(): string
    {
        return number_format($this->amount, $this->decimals, '.', '');
    }

    /**
     * Retorna o valor para serialização JSON
     */
    public function jsonSerialize(): float
    {
        return $this->toFloat();
    }
}

