<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Acabado extends Model
{
    protected $table = 'acabado';

    protected $primaryKey = 'id_acabado';

    public $timestamps = false;

    protected $fillable = [
        'tipo_acabado',
        'descripcion',
        'costo_adicional',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'costo_adicional' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function disenos(): HasMany
    {
        return $this->hasMany(Diseno::class, 'acabado_id', 'id_acabado');
    }
}
