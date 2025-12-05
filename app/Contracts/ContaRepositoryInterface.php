<?php

namespace App\Contracts;

use App\Models\Conta;

interface ContaRepositoryInterface
{
   
    public function buscarPorNumero(int $numero): Conta;


    public function salvar(Conta $conta): bool;
}

