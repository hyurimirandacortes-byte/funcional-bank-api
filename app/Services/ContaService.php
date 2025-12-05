<?php

namespace App\Services;

use App\Contracts\ContaRepositoryInterface;
use App\Contracts\ContaServiceInterface;
use App\Contracts\OperacaoBancariaInterface;
use App\Models\Conta;
use App\ValueObjects\Money;
use App\Strategies\OperacoesBancarias\DepositoStrategy;
use App\Strategies\OperacoesBancarias\SaqueStrategy;

/**
 * Service Layer com Dependency Injection e Strategy Pattern
 */
class ContaService implements ContaServiceInterface
{
    private ContaRepositoryInterface $repository;
    private OperacaoBancariaInterface $depositoStrategy;
    private OperacaoBancariaInterface $saqueStrategy;

    public function __construct(
        ContaRepositoryInterface $repository,
        ?OperacaoBancariaInterface $depositoStrategy = null,
        ?OperacaoBancariaInterface $saqueStrategy = null
    ) {
        $this->repository = $repository;
        $this->depositoStrategy = $depositoStrategy ?? new DepositoStrategy();
        $this->saqueStrategy = $saqueStrategy ?? new SaqueStrategy();
    }

    /**
     * Busca uma conta pelo número
     */
    public function buscarConta(int $numero): Conta
    {
        return $this->repository->buscarPorNumero($numero);
    }

    /**
     * Realiza um saque na conta usando Strategy Pattern
     */
    public function sacar(int $numero, Money $valor): Conta
    {
        $conta = $this->buscarConta($numero);
        return $this->saqueStrategy->executar($conta, $valor);
    }

    /**
     * Realiza um depósito na conta usando Strategy Pattern
     */
    public function depositar(int $numero, Money $valor): Conta
    {
        $conta = $this->buscarConta($numero);
        return $this->depositoStrategy->executar($conta, $valor);
    }

    /**
     * Obtém o saldo da conta
     */
    public function obterSaldo(int $numero): Money
    {
        $conta = $this->buscarConta($numero);
        return Money::fromFloat((float) $conta->saldo);
    }
}
