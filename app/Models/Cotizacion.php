<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cotizacion extends Model
{
    protected $table = 'cotizacion';

    protected $primaryKey = 'id_cotizacion';

    public $timestamps = false;

    protected $fillable = [
        'diseno_id',
        'fecha_solicitud',
        'precio_final',
        'observaciones_admin',
        'estado_cotizacion',
    ];

    protected function casts(): array
    {
        return [
            'diseno_id' => 'integer',
            'fecha_solicitud' => 'datetime',
            'precio_final' => 'decimal:2',
        ];
    }

    public function diseno(): BelongsTo
    {
        return $this->belongsTo(Diseno::class, 'diseno_id', 'id_diseno');
    }

    public function pedido(): HasOne
    {
        return $this->hasOne(Pedido::class, 'cotizacion_id', 'id_cotizacion');
    }
}
