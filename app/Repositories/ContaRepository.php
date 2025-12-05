<?php

namespace App\Repositories;

use App\Contracts\ContaRepositoryInterface;
use App\Models\Conta;
use App\Exceptions\ContaNaoEncontradaException;

class ContaRepository implements ContaRepositoryInterface
{
    /**
     * Busca uma conta pelo número
     */
    public function buscarPorNumero(int $numero): Conta
    {
        $conta = Conta::where('numero', $numero)->first();
        
        if (!$conta) {
            throw new ContaNaoEncontradaException($numero);
        }

        return $conta;
    }

    /**
     * Salva uma conta
     */
    public function salvar(Conta $conta): bool
    {
        return $conta->save();
    }
}

