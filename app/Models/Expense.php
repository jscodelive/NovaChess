<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'description',
        'amount_usd',
        'amount_bs',
        'exchange_rate_used',
        'expense_date',
        'is_recurring',
        'recurrence_period',
    ];

    protected $casts = [
        'amount_usd'          => 'decimal:2',
        'amount_bs'           => 'decimal:2',
        'exchange_rate_used'  => 'decimal:6',
        'expense_date'        => 'date',
        'is_recurring'        => 'boolean',
    ];

    public const CATEGORIES = [
        'labor'       => 'Mano de obra',
        'utilities'   => 'Servicios (luz, agua, gas)',
        'maintenance' => 'Mantenimiento',
        'transport'   => 'Transporte',
        'supplies'    => 'Insumos varios',
        'other'       => 'Otros',
    ];
}
