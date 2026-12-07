<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionMuebleTv extends Model
{
    protected $table = 'personalizacion_mueble_tv';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'ancho',
        'alto',
        'profundidad',
        'pulgadas_pantalla',
        'num_compartimentos',
        'num_cajones',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'ancho' => 'decimal:2',
            'alto' => 'decimal:2',
            'profundidad' => 'decimal:2',
            'pulgadas_pantalla' => 'decimal:2',
            'num_compartimentos' => 'integer',
            'num_cajones' => 'integer',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
