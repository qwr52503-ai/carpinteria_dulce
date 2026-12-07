<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $table = 'pedido';

    protected $primaryKey = 'id_pedido';

    public $timestamps = false;

    protected $fillable = [
        'cotizacion_id',
        'cliente_id',
        'fecha_pedido',
        'fecha_entrega_estimada',
        'monto_total',
        'estado_pedido_id',
    ];

    protected function casts(): array
    {
        return [
            'cotizacion_id' => 'integer',
            'cliente_id' => 'integer',
            'fecha_pedido' => 'datetime',
            'fecha_entrega_estimada' => 'date',
            'monto_total' => 'decimal:2',
            'estado_pedido_id' => 'integer',
        ];
    }

    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id', 'id_cotizacion');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id_cliente');
    }

    public function estadoPedido(): BelongsTo
    {
        return $this->belongsTo(EstadoPedido::class, 'estado_pedido_id', 'id_estado_pedido');
    }

    public function bitacoras(): HasMany
    {
        return $this->hasMany(BitacoraEstadoPedido::class, 'pedido_id', 'id_pedido');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'pedido_id', 'id_pedido');
    }
}
