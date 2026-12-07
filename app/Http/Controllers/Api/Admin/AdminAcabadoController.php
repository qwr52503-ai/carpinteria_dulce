<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acabado;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAcabadoController extends Controller
{
    public function index(): JsonResponse
    {
        $acabados = Acabado::withCount('disenos')->orderBy('id_acabado')->get();

        return response()->json(['data' => $acabados]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tipo_acabado' => ['required', 'string', 'max:100', 'unique:acabado,tipo_acabado'],
            'descripcion' => ['required', 'string'],
            'costo_adicional' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $acabado = Acabado::create([
            'tipo_acabado' => trim($validated['tipo_acabado']),
            'descripcion' => $validated['descripcion'] ?? null,
            'costo_adicional' => round((float) $validated['costo_adicional'], 2),
            'activo' => $validated['activo'] ?? true,
        ]);

        return response()->json([
            'message' => 'Acabado registrado correctamente.',
            'data' => $acabado,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $acabado = Acabado::findOrFail($id);

        $validated = $request->validate([
            'tipo_acabado' => [
                'required',
                'string',
                'max:100',
                Rule::unique('acabado', 'tipo_acabado')->ignore($acabado->id_acabado, 'id_acabado'),
            ],
            'descripcion' => ['required', 'string'],
            'costo_adicional' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $acabado->update([
            'tipo_acabado' => trim($validated['tipo_acabado']),
            'descripcion' => $validated['descripcion'] ?? null,
            'costo_adicional' => round((float) $validated['costo_adicional'], 2),
            'activo' => $validated['activo'] ?? $acabado->activo,
        ]);

        return response()->json([
            'message' => 'Acabado actualizado correctamente. Las cotizaciones confirmadas conservan su precio original.',
            'data' => $acabado->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $acabado = Acabado::withCount('disenos')->findOrFail($id);

        if ($acabado->disenos_count > 0) {
            $acabado->update(['activo' => false]);

            return response()->json([
                'message' => 'El acabado tiene diseños asociados; se desactivó en lugar de eliminarse físicamente.',
                'desactivado' => true,
                'data' => $acabado->fresh(),
            ]);
        }

        $acabado->delete();

        return response()->json([
            'message' => 'Acabado eliminado correctamente.',
            'desactivado' => false,
        ]);
    }
}
