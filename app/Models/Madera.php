<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Madera extends Model
{
    protected $table = 'madera';

    protected $primaryKey = 'id_madera';

    public $timestamps = false;

    protected $fillable = [
        'tipo_madera',
        'descripcion',
        'costo_m3',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'costo_m3' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function disenos(): HasMany
    {
        return $this->hasMany(Diseno::class, 'madera_id', 'id_madera');
    }
}
