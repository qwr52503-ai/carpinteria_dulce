<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mueble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMuebleController extends Controller
{
    public function index(): JsonResponse
    {
        $muebles = Mueble::with('categoria')
            ->withCount('disenos')
            ->orderByDesc('id_mueble')
            ->get();

        return response()->json(['data' => $muebles]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'categoria_id' => ['required', 'integer', 'exists:categoria_mueble,id_categoria'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string'],
            'precio_base' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'imagen_url' => ['nullable', 'string', 'max:255'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $imagenUrl = $validated['imagen_url'] ?? null;
        if ($request->hasFile('imagen')) {
            $imagenUrl = $this->guardarImagen($request);
        }

        $mueble = Mueble::create([
            'categoria_id' => $validated['categoria_id'],
            'nombre' => trim($validated['nombre']),
            'descripcion' => $validated['descripcion'] ?? null,
            'precio_base' => round((float) $validated['precio_base'], 2),
            'imagen_url' => $imagenUrl,
            'activo' => $validated['activo'] ?? true,
        ]);

        return response()->json([
            'message' => 'Mueble creado correctamente.',
            'data' => $mueble->load('categoria'),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $mueble = Mueble::findOrFail($id);

        $validated = $request->validate([
            'categoria_id' => ['required', 'integer', 'exists:categoria_mueble,id_categoria'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string'],
            'precio_base' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'imagen_url' => ['nullable', 'string', 'max:255'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $imagenUrl = array_key_exists('imagen_url', $validated)
            ? $validated['imagen_url']
            : $mueble->imagen_url;

        if ($request->hasFile('imagen')) {
            $imagenUrl = $this->guardarImagen($request);
        }

        $mueble->update([
            'categoria_id' => $validated['categoria_id'],
            'nombre' => trim($validated['nombre']),
            'descripcion' => $validated['descripcion'] ?? null,
            'precio_base' => round((float) $validated['precio_base'], 2),
            'imagen_url' => $imagenUrl,
            'activo' => $validated['activo'] ?? $mueble->activo,
        ]);

        return response()->json([
            'message' => 'Mueble actualizado correctamente.',
            'data' => $mueble->fresh('categoria'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $mueble = Mueble::withCount('disenos')->findOrFail($id);

        // Regla de negocio: no eliminar físicamente muebles con diseños relacionados; desactivarlos
        if ($mueble->disenos_count > 0) {
            $mueble->update(['activo' => false]);

            return response()->json([
                'message' => 'El mueble tiene diseños relacionados; se desactivó en lugar de eliminarse físicamente.',
                'desactivado' => true,
                'data' => $mueble->fresh('categoria'),
            ]);
        }

        $mueble->delete();

        return response()->json([
            'message' => 'Mueble eliminado correctamente.',
            'desactivado' => false,
        ]);
    }

    private function guardarImagen(Request $request): string
    {
        $file = $request->file('imagen');
        $dir = public_path('images/muebles');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'mueble_'.time().'_'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return '/images/muebles/'.$filename;
    }
}
