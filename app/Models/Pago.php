<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $table = 'pago';

    protected $primaryKey = 'id_pago';

    public $timestamps = false;

    protected $fillable = [
        'pedido_id',
        'monto',
        'fecha_pago',
        'metodo_pago',
        'comprobante_url',
    ];

    protected function casts(): array
    {
        return [
            'pedido_id' => 'integer',
            'monto' => 'decimal:2',
            'fecha_pago' => 'datetime',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id', 'id_pedido');
    }
}
