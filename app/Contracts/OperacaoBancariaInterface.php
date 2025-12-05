<?php

namespace App\Contracts;

use App\Models\Conta;
use App\ValueObjects\Money;

interface OperacaoBancariaInterface
{
 
    public function executar(Conta $conta, Money $valor): Conta;

 
    public function validar(Conta $conta, Money $valor): bool;
}

