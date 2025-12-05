<?php

namespace App\GraphQL\Queries;

use App\Contracts\ContaServiceInterface;


class SaldoQuery
{
    protected ContaServiceInterface $contaService;

    public function __construct(ContaServiceInterface $contaService)
    {
        $this->contaService = $contaService;
    }

    public function __invoke($_, array $args): float
    {
        $saldo = $this->contaService->obterSaldo($args['conta']);
        return $saldo->toFloat();
    }
}

