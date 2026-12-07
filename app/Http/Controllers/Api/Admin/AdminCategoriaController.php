<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriaMueble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCategoriaController extends Controller
{
    public function index(): JsonResponse
    {
        $categorias = CategoriaMueble::withCount('muebles')
            ->orderBy('id_categoria')
            ->get();

        return response()->json(['data' => $categorias]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:categoria_mueble,nombre'],
            'descripcion' => ['required', 'string'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $categoria = CategoriaMueble::create([
            'nombre' => trim($validated['nombre']),
            'descripcion' => $validated['descripcion'] ?? null,
            'activo' => $validated['activo'] ?? true,
        ]);

        return response()->json([
            'message' => 'Categoría creada correctamente.',
            'data' => $categoria,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $categoria = CategoriaMueble::findOrFail($id);

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categoria_mueble', 'nombre')->ignore($categoria->id_categoria, 'id_categoria'),
            ],
            'descripcion' => ['required', 'string'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $categoria->update([
            'nombre' => trim($validated['nombre']),
            'descripcion' => $validated['descripcion'] ?? null,
            'activo' => $validated['activo'] ?? $categoria->activo,
        ]);

        return response()->json([
            'message' => 'Categoría actualizada correctamente.',
            'data' => $categoria->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $categoria = CategoriaMueble::withCount('muebles')->findOrFail($id);

        if ($categoria->muebles_count > 0) {
            $categoria->update(['activo' => false]);

            return response()->json([
                'message' => 'La categoría tiene muebles asociados; se desactivó en lugar de eliminarse físicamente.',
                'desactivado' => true,
                'data' => $categoria->fresh(),
            ]);
        }

        $categoria->delete();

        return response()->json([
            'message' => 'Categoría eliminada correctamente.',
            'desactivado' => false,
        ]);
    }
}
