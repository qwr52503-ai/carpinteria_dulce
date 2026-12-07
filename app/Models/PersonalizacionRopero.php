<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionRopero extends Model
{
    protected $table = 'personalizacion_ropero';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'alto',
        'ancho',
        'profundidad',
        'num_puertas',
        'num_cajones',
        'num_repisas',
        'espacio_colgar',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'alto' => 'decimal:2',
            'ancho' => 'decimal:2',
            'profundidad' => 'decimal:2',
            'num_puertas' => 'integer',
            'num_cajones' => 'integer',
            'num_repisas' => 'integer',
            'espacio_colgar' => 'boolean',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
