<?php

namespace App\Services;

use App\Models\CategoriaMueble;
use App\Models\Diseno;
use App\Models\PersonalizacionCloset;
use App\Models\PersonalizacionComedor;
use App\Models\PersonalizacionEscritorio;
use App\Models\PersonalizacionLibrero;
use App\Models\PersonalizacionMesa;
use App\Models\PersonalizacionMuebleTv;
use App\Models\PersonalizacionRopero;
use App\Models\PersonalizacionSilla;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class PersonalizacionService
{
    public const TIPOS = [
        'mesa' => [
            'label' => 'Mesas',
            'categoria_nombre' => 'Mesas',
            'relation' => 'personalizacionMesa',
            'model' => PersonalizacionMesa::class,
            'fields' => ['largo', 'ancho', 'alto', 'forma_cubierta', 'tipo_patas', 'num_personas'],
        ],
        'silla' => [
            'label' => 'Sillas',
            'categoria_nombre' => 'Sillas',
            'relation' => 'personalizacionSilla',
            'model' => PersonalizacionSilla::class,
            'fields' => ['alto_asiento', 'ancho', 'profundidad', 'tipo_respaldo', 'asiento_acojinado'],
        ],
        'ropero' => [
            'label' => 'Roperos',
            'categoria_nombre' => 'Roperos',
            'relation' => 'personalizacionRopero',
            'model' => PersonalizacionRopero::class,
            'fields' => ['alto', 'ancho', 'profundidad', 'num_puertas', 'num_cajones', 'num_repisas', 'espacio_colgar'],
        ],
        'escritorio' => [
            'label' => 'Escritorios',
            'categoria_nombre' => 'Escritorios',
            'relation' => 'personalizacionEscritorio',
            'model' => PersonalizacionEscritorio::class,
            'fields' => ['largo', 'ancho', 'alto', 'num_cajones', 'pasacables', 'portateclado_extraible'],
        ],
        'librero' => [
            'label' => 'Libreros',
            'categoria_nombre' => 'Libreros',
            'relation' => 'personalizacionLibrero',
            'model' => PersonalizacionLibrero::class,
            'fields' => ['alto', 'ancho', 'profundidad', 'num_estantes', 'fondo_cerrado', 'soporte_peso_kg'],
        ],
        'closet' => [
            'label' => 'Closets',
            'categoria_nombre' => 'Closets',
            'relation' => 'personalizacionCloset',
            'model' => PersonalizacionCloset::class,
            'fields' => ['alto', 'ancho', 'profundidad', 'num_secciones', 'num_maleteros', 'puertas_corredizas'],
        ],
        'comedor' => [
            'label' => 'Comedores',
            'categoria_nombre' => 'Comedores',
            'relation' => 'personalizacionComedor',
            'model' => PersonalizacionComedor::class,
            'fields' => ['largo_mesa', 'ancho_mesa', 'num_sillas_incluidas', 'tipo_cabecera'],
        ],
        'mueble_tv' => [
            'label' => 'Muebles para TV',
            'categoria_nombre' => 'Muebles para TV',
            'relation' => 'personalizacionMuebleTv',
            'model' => PersonalizacionMuebleTv::class,
            'fields' => ['ancho', 'alto', 'profundidad', 'pulgadas_pantalla', 'num_compartimentos', 'num_cajones'],
        ],
    ];

    public static function allRelations(): array
    {
        return array_values(array_column(self::TIPOS, 'relation'));
    }

    public static function validTipos(): array
    {
        return array_keys(self::TIPOS);
    }

    public function resolveTipoFromCategoria(?CategoriaMueble $categoria): ?string
    {
        if (! $categoria) {
            return null;
        }

        $nombre = mb_strtolower(trim($categoria->nombre));

        return match (true) {
            str_contains($nombre, 'mesa') => 'mesa',
            str_contains($nombre, 'silla') => 'silla',
            str_contains($nombre, 'ropero') => 'ropero',
            str_contains($nombre, 'escritorio') => 'escritorio',
            str_contains($nombre, 'librero') => 'librero',
            str_contains($nombre, 'closet') => 'closet',
            str_contains($nombre, 'comedor') => 'comedor',
            str_contains($nombre, 'tv') => 'mueble_tv',
            default => null,
        };
    }

    public function validationRules(string $tipo, string $prefix = 'personalizacion.'): array
    {
        return match ($tipo) {
            'mesa' => [
                $prefix.'largo' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'alto' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'forma_cubierta' => ['required', 'string', 'max:80'],
                $prefix.'tipo_patas' => ['required', 'string', 'max:80'],
                $prefix.'num_personas' => ['required', 'integer', 'min:0', 'max:20'],
            ],
            'silla' => [
                $prefix.'alto_asiento' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'profundidad' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'tipo_respaldo' => ['required', 'string', 'max:80'],
                $prefix.'asiento_acojinado' => ['required', 'boolean'],
            ],
            'ropero' => [
                $prefix.'alto' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'profundidad' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'num_puertas' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'num_cajones' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'num_repisas' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'espacio_colgar' => ['required', 'boolean'],
            ],
            'escritorio' => [
                $prefix.'largo' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'alto' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'num_cajones' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'pasacables' => ['required', 'boolean'],
                $prefix.'portateclado_extraible' => ['required', 'boolean'],
            ],
            'librero' => [
                $prefix.'alto' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'profundidad' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'num_estantes' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'fondo_cerrado' => ['required', 'boolean'],
                $prefix.'soporte_peso_kg' => ['required', 'numeric', 'min:1', 'max:2000'],
            ],
            'closet' => [
                $prefix.'alto' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'profundidad' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'num_secciones' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'num_maleteros' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'puertas_corredizas' => ['required', 'boolean'],
            ],
            'comedor' => [
                $prefix.'largo_mesa' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'ancho_mesa' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'num_sillas_incluidas' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'tipo_cabecera' => ['required', 'string', 'max:80'],
            ],
            'mueble_tv' => [
                $prefix.'ancho' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'alto' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'profundidad' => ['required', 'numeric', 'min:10', 'max:400'],
                $prefix.'pulgadas_pantalla' => ['required', 'numeric', 'min:15', 'max:150'],
                $prefix.'num_compartimentos' => ['required', 'integer', 'min:0', 'max:20'],
                $prefix.'num_cajones' => ['required', 'integer', 'min:0', 'max:20'],
            ],
            default => throw new InvalidArgumentException("Tipo de personalización no válido: {$tipo}"),
        };
    }

    public function saveForDiseno(Diseno $diseno, string $tipo, array $data): Model
    {
        if (! isset(self::TIPOS[$tipo])) {
            throw new InvalidArgumentException("Tipo de personalización no válido: {$tipo}");
        }

        // Garantiza exclusividad: elimina personalizaciones de otros tipos si existieran
        foreach (self::TIPOS as $key => $meta) {
            if ($key !== $tipo) {
                $modelClass = $meta['model'];
                $modelClass::where('diseno_id', $diseno->id_diseno)->delete();
            }
        }

        $meta = self::TIPOS[$tipo];
        $payload = [];
        foreach ($meta['fields'] as $field) {
            $payload[$field] = $data[$field];
        }

        $modelClass = $meta['model'];

        return $modelClass::updateOrCreate(
            ['diseno_id' => $diseno->id_diseno],
            $payload
        );
    }

    /**
     * @return array{tipo: ?string, label: ?string, datos: ?array}
     */
    public function extractFromDiseno(Diseno $diseno): array
    {
        foreach (self::TIPOS as $tipo => $meta) {
            $relation = $meta['relation'];
            $record = $diseno->relationLoaded($relation)
                ? $diseno->getRelation($relation)
                : $diseno->{$relation}()->first();

            if ($record) {
                return [
                    'tipo' => $tipo,
                    'label' => $meta['label'],
                    'datos' => $record->toArray(),
                ];
            }
        }

        return [
            'tipo' => null,
            'label' => null,
            'datos' => null,
        ];
    }
}
