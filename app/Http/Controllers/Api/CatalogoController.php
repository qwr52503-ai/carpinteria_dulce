<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acabado;
use App\Models\CategoriaMueble;
use App\Models\Madera;
use App\Models\Mueble;
use App\Services\PersonalizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function categorias(PersonalizacionService $persService): JsonResponse
    {
        $categorias = CategoriaMueble::query()
            ->where('activo', true)
            ->withCount(['muebles' => fn ($q) => $q->where('activo', true)])
            ->orderBy('id_categoria')
            ->get()
            ->map(function (CategoriaMueble $cat) use ($persService) {
                $arr = $cat->toArray();
                $arr['tipo_personalizacion'] = $persService->resolveTipoFromCategoria($cat);

                return $arr;
            });

        return response()->json([
            'data' => $categorias,
        ]);
    }

    public function muebles(Request $request, PersonalizacionService $persService): JsonResponse
    {
        $query = Mueble::query()
            ->with('categoria')
            ->where('activo', true)
            ->whereHas('categoria', fn ($q) => $q->where('activo', true));

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', (int) $request->input('categoria_id'));
        }

        if ($request->filled('buscar')) {
            $termino = trim((string) $request->input('buscar'));
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'like', "%{$termino}%")
                    ->orWhere('descripcion', 'like', "%{$termino}%");
            });
        }

        $muebles = $query->orderBy('categoria_id')
            ->orderBy('id_mueble')
            ->get()
            ->map(function (Mueble $mueble) use ($persService) {
                $arr = $mueble->toArray();
                $arr['tipo_personalizacion'] = $persService->resolveTipoFromCategoria($mueble->categoria);

                return $arr;
            });

        return response()->json([
            'data' => $muebles,
        ]);
    }

    public function maderas(): JsonResponse
    {
        $maderas = Madera::query()
            ->where('activo', true)
            ->orderBy('id_madera')
            ->get();

        return response()->json([
            'data' => $maderas,
        ]);
    }

    public function acabados(): JsonResponse
    {
        $acabados = Acabado::query()
            ->where('activo', true)
            ->orderBy('id_acabado')
            ->get();

        return response()->json([
            'data' => $acabados,
        ]);
    }
}
