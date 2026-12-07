<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraEstadoPedido extends Model
{
    protected $table = 'bitacora_estado_pedido';

    protected $primaryKey = 'id_bitacora';

    public $timestamps = false;

    protected $fillable = [
        'pedido_id',
        'estado_pedido_id',
        'fecha_cambio',
        'comentario',
    ];

    protected function casts(): array
    {
        return [
            'pedido_id' => 'integer',
            'estado_pedido_id' => 'integer',
            'fecha_cambio' => 'datetime',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id', 'id_pedido');
    }

    public function estadoPedido(): BelongsTo
    {
        return $this->belongsTo(EstadoPedido::class, 'estado_pedido_id', 'id_estado_pedido');
    }
}
