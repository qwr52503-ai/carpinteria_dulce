<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acabado;
use App\Models\Madera;
use App\Models\Mueble;
use App\Services\CotizacionService;
use App\Services\PersonalizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CotizacionController extends Controller
{
    public function estimar(
        Request $request,
        PersonalizacionService $persService,
        CotizacionService $cotService
    ): JsonResponse {
        $base = $request->validate([
            'tipo' => ['required', 'string', Rule::in(PersonalizacionService::validTipos())],
            'mueble_id' => ['nullable', 'integer', 'exists:mueble,id_mueble'],
            'madera_id' => ['required', 'integer', 'exists:madera,id_madera'],
            'acabado_id' => ['required', 'integer', 'exists:acabado,id_acabado'],
            'personalizacion' => ['required', 'array'],
        ]);

        $tipo = $base['tipo'];
        $validatedPers = $request->validate($persService->validationRules($tipo));

        $madera = Madera::where('id_madera', $base['madera_id'])->where('activo', true)->first();
        if (! $madera) {
            return response()->json(['message' => 'La madera seleccionada no está disponible.'], 422);
        }

        $acabado = Acabado::where('id_acabado', $base['acabado_id'])->where('activo', true)->first();
        if (! $acabado) {
            return response()->json(['message' => 'El acabado seleccionado no está disponible.'], 422);
        }

        $mueble = null;
        if (! empty($base['mueble_id'])) {
            $mueble = Mueble::with('categoria')
                ->where('id_mueble', $base['mueble_id'])
                ->where('activo', true)
                ->first();
            if (! $mueble) {
                return response()->json(['message' => 'El mueble base seleccionado no está activo.'], 422);
            }
        }

        $estimacion = $cotService->calcularEstimacion(
            $tipo,
            $validatedPers['personalizacion'],
            $madera,
            $acabado,
            $mueble
        );

        return response()->json([
            'message' => 'Cotización estimada calculada en el servidor. El administrador confirmará el precio final.',
            'data' => array_merge($estimacion, [
                'tipo' => $tipo,
                'madera' => $madera->tipo_madera,
                'acabado' => $acabado->tipo_acabado,
                'mueble' => $mueble?->nombre,
            ]),
        ]);
    }
}
