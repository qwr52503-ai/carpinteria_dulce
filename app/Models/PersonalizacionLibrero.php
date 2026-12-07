<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionLibrero extends Model
{
    protected $table = 'personalizacion_librero';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'alto',
        'ancho',
        'profundidad',
        'num_estantes',
        'fondo_cerrado',
        'soporte_peso_kg',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'alto' => 'decimal:2',
            'ancho' => 'decimal:2',
            'profundidad' => 'decimal:2',
            'num_estantes' => 'integer',
            'fondo_cerrado' => 'boolean',
            'soporte_peso_kg' => 'decimal:2',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
