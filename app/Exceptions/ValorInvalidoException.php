<?php

namespace App\Exceptions;

use Exception;

class ValorInvalidoException extends Exception
{
    public function __construct(string $message = "Valor inválido para operação bancária.", int $code = 400, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

