<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'user_id'
    ];

    public function user():BelongsTo {
        return $this->belongsTo(User::class);
    }

    //UN DESCRIPTOR DE ACCESO MODIFICA EL VALOR DESPUÉS DE LEER LA BASE DE DATOS, SIN CAMBIAR ESTA
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => strtoupper($value),
        );
    }

    //UN MUTADOR MODIFICA EL VALOR ANTES DE GUARDARLO EN LA BASE DE DATOS
}
