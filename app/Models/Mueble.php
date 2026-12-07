<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mueble extends Model
{
    protected $table = 'mueble';

    protected $primaryKey = 'id_mueble';

    public $timestamps = false;

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio_base',
        'imagen_url',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'categoria_id' => 'integer',
            'precio_base' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaMueble::class, 'categoria_id', 'id_categoria');
    }

    public function disenos(): HasMany
    {
        return $this->hasMany(Diseno::class, 'mueble_id', 'id_mueble');
    }
}
