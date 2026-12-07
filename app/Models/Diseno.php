<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Diseno extends Model
{
    protected $table = 'diseno';

    protected $primaryKey = 'id_diseno';

    public $timestamps = false;

    protected $fillable = [
        'cliente_id',
        'mueble_id',
        'madera_id',
        'acabado_id',
        'fecha_creacion',
        'precio_estimado',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'mueble_id' => 'integer',
            'madera_id' => 'integer',
            'acabado_id' => 'integer',
            'fecha_creacion' => 'datetime',
            'precio_estimado' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id_cliente');
    }

    public function mueble(): BelongsTo
    {
        return $this->belongsTo(Mueble::class, 'mueble_id', 'id_mueble');
    }

    public function madera(): BelongsTo
    {
        return $this->belongsTo(Madera::class, 'madera_id', 'id_madera');
    }

    public function acabado(): BelongsTo
    {
        return $this->belongsTo(Acabado::class, 'acabado_id', 'id_acabado');
    }

    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionMesa(): HasOne
    {
        return $this->hasOne(PersonalizacionMesa::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionSilla(): HasOne
    {
        return $this->hasOne(PersonalizacionSilla::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionRopero(): HasOne
    {
        return $this->hasOne(PersonalizacionRopero::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionEscritorio(): HasOne
    {
        return $this->hasOne(PersonalizacionEscritorio::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionLibrero(): HasOne
    {
        return $this->hasOne(PersonalizacionLibrero::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionCloset(): HasOne
    {
        return $this->hasOne(PersonalizacionCloset::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionComedor(): HasOne
    {
        return $this->hasOne(PersonalizacionComedor::class, 'diseno_id', 'id_diseno');
    }

    public function personalizacionMuebleTv(): HasOne
    {
        return $this->hasOne(PersonalizacionMuebleTv::class, 'diseno_id', 'id_diseno');
    }
}
