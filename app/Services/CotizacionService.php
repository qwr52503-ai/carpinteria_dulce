<?php

namespace App\Services;

use App\Models\Acabado;
use App\Models\Madera;
use App\Models\Mueble;
use InvalidArgumentException;

class CotizacionService
{
    public const ALTURA_ESTANDAR_COMEDOR_CM = 75.0;

    /**
     * Calcula la cotización estimada en el servidor.
     *
     * Fórmula:
     *   Volumen (m³) = (Dim1 × Dim2 × Dim3) / 1,000,000
     *   Costo madera = Volumen × madera.costo_m3
     *   Precio estimado = round(precio_base + costo_madera + acabado.costo_adicional, 2)
     */
    public function calcularEstimacion(
        string $tipo,
        array $personalizacion,
        Madera $madera,
        Acabado $acabado,
        ?Mueble $mueble = null
    ): array {
        [$d1, $d2, $d3, $criterio] = $this->extraerDimensionesCm($tipo, $personalizacion);

        $volumenM3 = ($d1 * $d2 * $d3) / 1_000_000;
        $precioBase = $mueble ? (float) $mueble->precio_base : 0.0;
        $costoMadera = $volumenM3 * (float) $madera->costo_m3;
        $costoAcabado = (float) $acabado->costo_adicional;
        $precioEstimado = round($precioBase + $costoMadera + $costoAcabado, 2);

        return [
            'precio_base' => round($precioBase, 2),
            'volumen_m3' => round($volumenM3, 6),
            'costo_m3' => round((float) $madera->costo_m3, 2),
            'costo_madera' => round($costoMadera, 2),
            'costo_acabado' => round($costoAcabado, 2),
            'precio_estimado' => $precioEstimado,
            'dimensiones_cm' => [
                'd1' => $d1,
                'd2' => $d2,
                'd3' => $d3,
            ],
            'criterio_calculo' => $criterio,
            'es_estimada' => true,
        ];
    }

    /**
     * @return array{0: float, 1: float, 2: float, 3: string}
     */
    private function extraerDimensionesCm(string $tipo, array $p): array
    {
        return match ($tipo) {
            'mesa', 'escritorio' => [
                (float) $p['largo'],
                (float) $p['ancho'],
                (float) $p['alto'],
                'Volumen calculado con largo × ancho × alto (cm) / 1,000,000.',
            ],
            'ropero', 'librero', 'closet', 'mueble_tv' => [
                (float) $p['alto'],
                (float) $p['ancho'],
                (float) $p['profundidad'],
                'Volumen calculado con alto × ancho × profundidad (cm) / 1,000,000.',
            ],
            'silla' => [
                (float) $p['alto_asiento'],
                (float) $p['ancho'],
                (float) $p['profundidad'],
                'Volumen calculado con alto_asiento × ancho × profundidad (cm) / 1,000,000.',
            ],
            'comedor' => [
                (float) $p['largo_mesa'],
                (float) $p['ancho_mesa'],
                self::ALTURA_ESTANDAR_COMEDOR_CM,
                'Volumen calculado con largo_mesa × ancho_mesa × 75 cm (altura estándar de mesa de comedor) / 1,000,000.',
            ],
            default => throw new InvalidArgumentException("Tipo de mueble no soportado: {$tipo}"),
        };
    }
}
