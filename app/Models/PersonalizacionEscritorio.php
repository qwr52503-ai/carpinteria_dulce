<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionEscritorio extends Model
{
    protected $table = 'personalizacion_escritorio';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'largo',
        'ancho',
        'alto',
        'num_cajones',
        'pasacables',
        'portateclado_extraible',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'largo' => 'decimal:2',
            'ancho' => 'decimal:2',
            'alto' => 'decimal:2',
            'num_cajones' => 'integer',
            'pasacables' => 'boolean',
            'portateclado_extraible' => 'boolean',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
