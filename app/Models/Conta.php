<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\ValueObjects\Money;


class Conta extends Model
{
    use HasFactory;

    protected $table = 'contas';

    protected $fillable = [
        'numero',
        'saldo',
    ];

    protected $casts = [
        'numero' => 'integer',
        'saldo' => 'decimal:2',
    ];

    
    public function temSaldoSuficiente(Money $valor): bool
    {
        $saldoAtual = Money::fromFloat((float) $this->saldo);
        return $saldoAtual->greaterThanOrEqual($valor);
    }

    public function getSaldoAsMoney(): Money
    {
        return Money::fromFloat((float) $this->saldo);
    }

    public function sacar(float $valor): bool
    {
        if (!$this->temSaldoSuficiente(Money::fromFloat($valor))) {
            return false;
        }

        $this->saldo -= $valor;
        return $this->save();
    }

    public function depositar(float $valor): bool
    {
        $this->saldo += $valor;
        return $this->save();
    }
}

