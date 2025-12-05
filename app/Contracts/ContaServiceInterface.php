<?php

namespace App\Contracts;

use App\Models\Conta;
use App\ValueObjects\Money;

interface ContaServiceInterface
{
  
    public function buscarConta(int $numero): Conta;

  
    public function sacar(int $numero, Money $valor): Conta;


    public function depositar(int $numero, Money $valor): Conta;

    public function obterSaldo(int $numero): Money;
}

