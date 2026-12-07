<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Madera;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMaderaController extends Controller
{
    public function index(): JsonResponse
    {
        $maderas = Madera::withCount('disenos')->orderBy('id_madera')->get();

        return response()->json(['data' => $maderas]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tipo_madera' => ['required', 'string', 'max:100', 'unique:madera,tipo_madera'],
            'descripcion' => ['required', 'string'],
            'costo_m3' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $madera = Madera::create([
            'tipo_madera' => trim($validated['tipo_madera']),
            'descripcion' => $validated['descripcion'] ?? null,
            'costo_m3' => round((float) $validated['costo_m3'], 2),
            'activo' => $validated['activo'] ?? true,
        ]);

        return response()->json([
            'message' => 'Madera registrada correctamente.',
            'data' => $madera,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $madera = Madera::findOrFail($id);

        $validated = $request->validate([
            'tipo_madera' => [
                'required',
                'string',
                'max:100',
                Rule::unique('madera', 'tipo_madera')->ignore($madera->id_madera, 'id_madera'),
            ],
            'descripcion' => ['required', 'string'],
            'costo_m3' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        // Los cambios de precio nunca alteran cotizaciones ya confirmadas (éstas almacenan precio_final)
        $madera->update([
            'tipo_madera' => trim($validated['tipo_madera']),
            'descripcion' => $validated['descripcion'] ?? null,
            'costo_m3' => round((float) $validated['costo_m3'], 2),
            'activo' => $validated['activo'] ?? $madera->activo,
        ]);

        return response()->json([
            'message' => 'Madera actualizada correctamente. Las cotizaciones confirmadas conservan su precio original.',
            'data' => $madera->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $madera = Madera::withCount('disenos')->findOrFail($id);

        if ($madera->disenos_count > 0) {
            $madera->update(['activo' => false]);

            return response()->json([
                'message' => 'La madera tiene diseños asociados; se desactivó en lugar de eliminarse físicamente.',
                'desactivado' => true,
                'data' => $madera->fresh(),
            ]);
        }

        $madera->delete();

        return response()->json([
            'message' => 'Madera eliminada correctamente.',
            'desactivado' => false,
        ]);
    }
}
