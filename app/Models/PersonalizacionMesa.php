<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionMesa extends Model
{
    protected $table = 'personalizacion_mesa';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'largo',
        'ancho',
        'alto',
        'forma_cubierta',
        'tipo_patas',
        'num_personas',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'largo' => 'decimal:2',
            'ancho' => 'decimal:2',
            'alto' => 'decimal:2',
            'num_personas' => 'integer',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
