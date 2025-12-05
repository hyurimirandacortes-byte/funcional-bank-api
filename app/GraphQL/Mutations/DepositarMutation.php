<?php

namespace App\GraphQL\Mutations;

use App\Contracts\ContaServiceInterface;
use App\ValueObjects\Money;
use App\ValueObjects\ContaResponse;


class DepositarMutation
{
    protected ContaServiceInterface $contaService;

    public function __construct(ContaServiceInterface $contaService)
    {
        $this->contaService = $contaService;
    }

    public function __invoke($_, array $args): array
    {
        $valor = Money::fromFloat((float) $args['valor']);
        $conta = $this->contaService->depositar($args['conta'], $valor);
        
        $response = ContaResponse::fromConta($conta);
        return $response->toArray();
    }
}

