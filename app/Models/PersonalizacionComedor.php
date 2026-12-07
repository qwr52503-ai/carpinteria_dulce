<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalizacionComedor extends Model
{
    protected $table = 'personalizacion_comedor';

    protected $primaryKey = 'id_personalizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'largo_mesa',
        'ancho_mesa',
        'num_sillas_incluidas',
        'tipo_cabecera',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'largo_mesa' => 'decimal:2',
            'ancho_mesa' => 'decimal:2',
            'num_sillas_incluidas' => 'integer',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }
}
