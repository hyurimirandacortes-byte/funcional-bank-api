<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use GraphQL\Error\Error as GraphQLError;
use Throwable;

class Handler extends ExceptionHandler
{

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

   
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Converte exceções customizadas para erros GraphQL
        $this->renderable(function (ContaNaoEncontradaException $e, $request) {
            if ($request->expectsJson() || $request->is('graphql')) {
                throw new GraphQLError($e->getMessage());
            }
        });

        $this->renderable(function (SaldoInsuficienteException $e, $request) {
            if ($request->expectsJson() || $request->is('graphql')) {
                throw new GraphQLError($e->getMessage());
            }
        });

        $this->renderable(function (ValorInvalidoException $e, $request) {
            if ($request->expectsJson() || $request->is('graphql')) {
                throw new GraphQLError($e->getMessage());
            }
        });

        // Converte ModelNotFoundException para ContaNaoEncontradaException
        $this->renderable(function (ModelNotFoundException $e, $request) {
            if ($request->expectsJson() || $request->is('graphql')) {
                if (str_contains($e->getMessage(), 'Conta')) {
                    throw new GraphQLError("Conta não encontrada.");
                }
            }
        });
    }
}

