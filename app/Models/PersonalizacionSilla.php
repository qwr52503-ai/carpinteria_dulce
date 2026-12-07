<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionSilla extends Model
{
    protected $table = 'personalizacion_silla';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'alto_asiento',
        'ancho',
        'profundidad',
        'tipo_respaldo',
        'asiento_acojinado',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'alto_asiento' => 'decimal:2',
            'ancho' => 'decimal:2',
            'profundidad' => 'decimal:2',
            'asiento_acojinado' => 'boolean',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
