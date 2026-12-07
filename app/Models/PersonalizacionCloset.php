<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionCloset extends Model
{
    protected $table = 'personalizacion_closet';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'alto',
        'ancho',
        'profundidad',
        'num_secciones',
        'num_maleteros',
        'puertas_corredizas',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'alto' => 'decimal:2',
            'ancho' => 'decimal:2',
            'profundidad' => 'decimal:2',
            'num_secciones' => 'integer',
            'num_maleteros' => 'integer',
            'puertas_corredizas' => 'boolean',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
