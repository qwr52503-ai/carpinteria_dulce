<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaMueble extends Model
{
    protected $table = 'categoria_mueble';

    protected $primaryKey = 'id_categoria';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function muebles(): HasMany
    {
        return $this->hasMany(Mueble::class, 'categoria_id', 'id_categoria');
    }
}
