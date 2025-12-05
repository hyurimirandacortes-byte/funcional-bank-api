<?php

namespace App\Exceptions;

use Exception;

class ContaNaoEncontradaException extends Exception
{
    public function __construct(int $numero, int $code = 404, ?\Throwable $previous = null)
    {
        $message = "Conta número {$numero} não encontrada.";
        parent::__construct($message, $code, $previous);
    }
}

