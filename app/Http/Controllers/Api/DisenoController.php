<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Acabado;
use App\Models\Diseno;
use App\Models\Madera;
use App\Models\Mueble;
use App\Services\CotizacionService;
use App\Services\PersonalizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DisenoController extends Controller
{
    private const MAX_DISENOS_POR_CLIENTE = 20;

    public function index(Request $request, PersonalizacionService $persService): JsonResponse
    {
        $cliente = $request->user()->cliente;
        if (! $cliente) {
            return response()->json(['message' => 'El usuario no tiene perfil de cliente registrado.'], 422);
        }

        $disenos = Diseno::query()
            ->where('cliente_id', $cliente->id_cliente)
            ->with(array_merge(
                ['mueble.categoria', 'madera', 'acabado', 'cotizaciones.pedido.estadoPedido'],
                PersonalizacionService::allRelations()
            ))
            ->orderByDesc('id_diseno')
            ->get()
            ->map(fn (Diseno $d) => $this->formatDiseno($d, $persService));

        return response()->json([
            'data' => $disenos,
            'limite_maximo' => self::MAX_DISENOS_POR_CLIENTE,
            'total' => $disenos->count(),
        ]);
    }

    public function show(Request $request, int $id, PersonalizacionService $persService): JsonResponse
    {
        $cliente = $request->user()->cliente;
        $diseno = Diseno::with(array_merge(
            ['mueble.categoria', 'madera', 'acabado', 'cotizaciones.pedido.estadoPedido'],
            PersonalizacionService::allRelations()
        ))->findOrFail($id);

        if (! $cliente || $diseno->cliente_id !== $cliente->id_cliente) {
            return response()->json(['message' => 'No tienes permiso para ver este diseño.'], 403);
        }

        return response()->json([
            'data' => $this->formatDiseno($diseno, $persService),
        ]);
    }

    public function store(
        Request $request,
        PersonalizacionService $persService,
        CotizacionService $cotService
    ): JsonResponse {
        $cliente = $request->user()->cliente;
        if (! $cliente) {
            return response()->json(['message' => 'El usuario no tiene perfil de cliente registrado.'], 422);
        }

        $actuales = Diseno::where('cliente_id', $cliente->id_cliente)->count();
        if ($actuales >= self::MAX_DISENOS_POR_CLIENTE) {
            return response()->json([
                'message' => 'Has alcanzado el límite máximo de 20 diseños guardados.',
            ], 422);
        }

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
        $acabado = Acabado::where('id_acabado', $base['acabado_id'])->where('activo', true)->first();
        if (! $madera || ! $acabado) {
            return response()->json(['message' => 'La madera o el acabado seleccionados no están activos.'], 422);
        }

        $mueble = null;
        if (! empty($base['mueble_id'])) {
            $mueble = Mueble::with('categoria')
                ->where('id_mueble', $base['mueble_id'])
                ->where('activo', true)
                ->first();
            if (! $mueble) {
                return response()->json(['message' => 'El mueble seleccionado no está activo.'], 422);
            }
            $tipoMueble = $persService->resolveTipoFromCategoria($mueble->categoria);
            if ($tipoMueble !== null && $tipoMueble !== $tipo) {
                return response()->json([
                    'message' => 'El tipo de personalización no coincide con la categoría del mueble seleccionado.',
                ], 422);
            }
        }

        $estimacion = $cotService->calcularEstimacion(
            $tipo,
            $validatedPers['personalizacion'],
            $madera,
            $acabado,
            $mueble
        );

        $diseno = DB::transaction(function () use ($cliente, $mueble, $madera, $acabado, $estimacion, $persService, $tipo, $validatedPers): Diseno {
            $diseno = Diseno::create([
                'cliente_id' => $cliente->id_cliente,
                'mueble_id' => $mueble?->id_mueble,
                'madera_id' => $madera->id_madera,
                'acabado_id' => $acabado->id_acabado,
                'precio_estimado' => $estimacion['precio_estimado'],
                'estado' => 'guardado',
            ]);

            $persService->saveForDiseno($diseno, $tipo, $validatedPers['personalizacion']);

            return $diseno;
        });

        $diseno->load(array_merge(
            ['mueble.categoria', 'madera', 'acabado', 'cotizaciones.pedido.estadoPedido'],
            PersonalizacionService::allRelations()
        ));

        return response()->json([
            'message' => 'Diseño personalizado guardado correctamente.',
            'data' => $this->formatDiseno($diseno, $persService),
            'estimacion' => $estimacion,
        ], 201);
    }

    public function update(
        Request $request,
        int $id,
        PersonalizacionService $persService,
        CotizacionService $cotService
    ): JsonResponse {
        $cliente = $request->user()->cliente;
        $diseno = Diseno::with(['cotizaciones.pedido'])->findOrFail($id);

        if (! $cliente || $diseno->cliente_id !== $cliente->id_cliente) {
            return response()->json(['message' => 'No tienes permiso para modificar este diseño.'], 403);
        }

        if ($diseno->cotizaciones()->whereHas('pedido')->exists()) {
            return response()->json([
                'message' => 'No se puede modificar un diseño que ya está relacionado con un pedido.',
            ], 422);
        }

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
        $acabado = Acabado::where('id_acabado', $base['acabado_id'])->where('activo', true)->first();
        if (! $madera || ! $acabado) {
            return response()->json(['message' => 'La madera o el acabado seleccionados no están activos.'], 422);
        }

        $mueble = null;
        if (! empty($base['mueble_id'])) {
            $mueble = Mueble::with('categoria')
                ->where('id_mueble', $base['mueble_id'])
                ->where('activo', true)
                ->first();
            if (! $mueble) {
                return response()->json(['message' => 'El mueble seleccionado no está activo.'], 422);
            }
        }

        $estimacion = $cotService->calcularEstimacion(
            $tipo,
            $validatedPers['personalizacion'],
            $madera,
            $acabado,
            $mueble
        );

        DB::transaction(function () use ($diseno, $mueble, $madera, $acabado, $estimacion, $persService, $tipo, $validatedPers): void {
            $diseno->update([
                'mueble_id' => $mueble?->id_mueble,
                'madera_id' => $madera->id_madera,
                'acabado_id' => $acabado->id_acabado,
                'precio_estimado' => $estimacion['precio_estimado'],
            ]);

            $persService->saveForDiseno($diseno, $tipo, $validatedPers['personalizacion']);
        });

        $diseno->refresh()->load(array_merge(
            ['mueble.categoria', 'madera', 'acabado', 'cotizaciones.pedido.estadoPedido'],
            PersonalizacionService::allRelations()
        ));

        return response()->json([
            'message' => 'Diseño actualizado correctamente.',
            'data' => $this->formatDiseno($diseno, $persService),
            'estimacion' => $estimacion,
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $cliente = $request->user()->cliente;
        $diseno = Diseno::with(['cotizaciones.pedido'])->findOrFail($id);

        if (! $cliente || $diseno->cliente_id !== $cliente->id_cliente) {
            return response()->json(['message' => 'No tienes permiso para eliminar este diseño.'], 403);
        }

        if ($diseno->cotizaciones()->whereHas('pedido')->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un diseño que ya está relacionado con un pedido.',
            ], 422);
        }

        DB::transaction(function () use ($diseno): void {
            // Eliminar cotizaciones sin pedido primero (FK ON DELETE RESTRICT)
            $diseno->cotizaciones()->delete();
            // Al eliminar diseno, la tabla personalizacion_* correspondiente se elimina por ON DELETE CASCADE
            $diseno->delete();
        });

        return response()->json([
            'message' => 'Diseño eliminado correctamente.',
        ]);
    }

    private function formatDiseno(Diseno $diseno, PersonalizacionService $persService): array
    {
        $extracted = $persService->extractFromDiseno($diseno);
        $tienePedido = $diseno->cotizaciones->contains(fn ($c) => $c->pedido !== null);
        $ultimaCotizacion = $diseno->cotizaciones->sortByDesc('id_cotizacion')->first();

        return [
            'id_diseno' => $diseno->id_diseno,
            'cliente_id' => $diseno->cliente_id,
            'mueble_id' => $diseno->mueble_id,
            'madera_id' => $diseno->madera_id,
            'acabado_id' => $diseno->acabado_id,
            'fecha_creacion' => $diseno->fecha_creacion,
            'precio_estimado' => $diseno->precio_estimado,
            'estado' => $diseno->estado,
            'mueble' => $diseno->mueble,
            'madera' => $diseno->madera,
            'acabado' => $diseno->acabado,
            'tipo_personalizacion' => $extracted['tipo'],
            'tipo_label' => $extracted['label'],
            'personalizacion' => $extracted['datos'],
            'cotizaciones' => $diseno->cotizaciones,
            'ultima_cotizacion' => $ultimaCotizacion,
            'tiene_pedido' => $tienePedido,
            'puede_editar' => ! $tienePedido,
        ];
    }
}
