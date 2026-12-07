<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\Mueble;
use App\Models\Pago;
use App\Models\Pedido;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReporteController extends Controller
{
    public function consultar(Request $request, string $tipo): JsonResponse
    {
        $reporte = $this->construirDatos($tipo, $request);
        if (! $reporte) {
            return response()->json(['message' => 'Tipo de reporte no válido.'], 404);
        }

        return response()->json(['data' => $reporte]);
    }

    public function exportarPdf(Request $request, string $tipo): Response
    {
        $reporte = $this->construirDatos($tipo, $request);
        if (! $reporte) {
            return response()->json(['message' => 'Tipo de reporte no válido.'], 404);
        }

        $pdf = Pdf::loadView('reportes.pdf', [
            'reporte' => $reporte,
            'fechaGeneracion' => now()->format('d/m/Y H:i'),
        ])->setPaper('letter', 'landscape');

        $filename = "reporte_{$tipo}_".now()->format('Ymd_His').'.pdf';

        return $pdf->download($filename);
    }

    public function exportarExcel(Request $request, string $tipo): Response|StreamedResponse
    {
        $reporte = $this->construirDatos($tipo, $request);
        if (! $reporte) {
            return response()->json(['message' => 'Tipo de reporte no válido.'], 404);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr($reporte['titulo'], 0, 31));

        // Título
        $sheet->setCellValue('A1', 'CARPINTERÍA — '.$reporte['titulo']);
        $sheet->setCellValue('A2', 'Generado: '.now()->format('d/m/Y H:i'));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        // Encabezados
        $headerRow = 4;
        foreach ($reporte['columnas'] as $index => $col) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $col);
            $sheet->getStyle("{$colLetter}{$headerRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4A2E1B']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        // Filas
        $rowNum = $headerRow + 1;
        foreach ($reporte['filas'] as $fila) {
            foreach (array_values($fila) as $colIndex => $valor) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
                $sheet->setCellValue("{$colLetter}{$rowNum}", $valor);
            }
            $rowNum++;
        }

        $filename = "reporte_{$tipo}_".now()->format('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function construirDatos(string $tipo, Request $request): ?array
    {
        $desde = $request->input('desde');
        $hasta = $request->input('hasta');
        $estado = $request->input('estado');

        return match ($tipo) {
            'clientes' => $this->reporteClientes(),
            'muebles' => $this->reporteMuebles(),
            'cotizaciones' => $this->reporteCotizaciones($desde, $hasta, $estado),
            'pedidos' => $this->reportePedidos($desde, $hasta, $estado),
            'pagos' => $this->reportePagos($desde, $hasta),
            default => null,
        };
    }

    private function reporteClientes(): array
    {
        $clientes = Cliente::with('usuario')->withCount(['disenos', 'pedidos'])->orderBy('id_cliente')->get();

        return [
            'tipo' => 'clientes',
            'titulo' => 'Reporte de Clientes',
            'columnas' => ['ID', 'Nombre completo', 'Correo', 'Teléfono', 'Ciudad', 'Diseños', 'Pedidos'],
            'filas' => $clientes->map(fn (Cliente $c) => [
                $c->id_cliente,
                trim(($c->usuario?->nombre ?? '').' '.($c->usuario?->apellidos ?? '')),
                $c->usuario?->correo ?? '-',
                $c->telefono,
                $c->ciudad ?? '-',
                $c->disenos_count,
                $c->pedidos_count,
            ])->all(),
            'total_registros' => $clientes->count(),
            'resumen' => ['Total clientes' => $clientes->count()],
        ];
    }

    private function reporteMuebles(): array
    {
        $muebles = Mueble::with('categoria')->withCount('disenos')->orderBy('categoria_id')->orderBy('id_mueble')->get();

        return [
            'tipo' => 'muebles',
            'titulo' => 'Reporte de Catálogo de Muebles',
            'columnas' => ['ID', 'Nombre', 'Categoría', 'Precio base', 'Estado', 'Diseños asociados'],
            'filas' => $muebles->map(fn (Mueble $m) => [
                $m->id_mueble,
                $m->nombre,
                $m->categoria?->nombre ?? '-',
                '$'.number_format((float) $m->precio_base, 2),
                $m->activo ? 'Activo' : 'Inactivo',
                $m->disenos_count,
            ])->all(),
            'total_registros' => $muebles->count(),
            'resumen' => [
                'Total muebles' => $muebles->count(),
                'Activos' => $muebles->where('activo', true)->count(),
            ],
        ];
    }

    private function reporteCotizaciones(?string $desde, ?string $hasta, ?string $estado): array
    {
        $query = Cotizacion::with(['diseno.cliente.usuario', 'diseno.mueble', 'diseno.madera', 'diseno.acabado'])
            ->orderByDesc('id_cotizacion');

        if ($desde) {
            $query->whereDate('fecha_solicitud', '>=', $desde);
        }
        if ($hasta) {
            $query->whereDate('fecha_solicitud', '<=', $hasta);
        }
        if ($estado) {
            $query->where('estado_cotizacion', $estado);
        }

        $items = $query->get();

        return [
            'tipo' => 'cotizaciones',
            'titulo' => 'Reporte de Cotizaciones',
            'columnas' => ['ID', 'Cliente', 'Mueble / Diseño', 'Madera / Acabado', 'Precio estimado', 'Precio final', 'Estado', 'Fecha'],
            'filas' => $items->map(fn (Cotizacion $c) => [
                $c->id_cotizacion,
                trim(($c->diseno?->cliente?->usuario?->nombre ?? '').' '.($c->diseno?->cliente?->usuario?->apellidos ?? '')),
                $c->diseno?->mueble?->nombre ?? ('Diseño #'.$c->diseno_id),
                ($c->diseno?->madera?->tipo_madera ?? '-').' / '.($c->diseno?->acabado?->tipo_acabado ?? '-'),
                '$'.number_format((float) ($c->diseno?->precio_estimado ?? 0), 2),
                $c->precio_final !== null ? '$'.number_format((float) $c->precio_final, 2) : 'Pendiente',
                ucfirst(str_replace('_', ' ', $c->estado_cotizacion)),
                optional($c->fecha_solicitud)->format('d/m/Y H:i') ?? '-',
            ])->all(),
            'total_registros' => $items->count(),
            'resumen' => [
                'Total cotizaciones' => $items->count(),
                'Confirmadas' => $items->where('estado_cotizacion', 'confirmada')->count(),
            ],
        ];
    }

    private function reportePedidos(?string $desde, ?string $hasta, ?string $estado): array
    {
        $query = Pedido::with(['cliente.usuario', 'estadoPedido', 'pagos', 'cotizacion'])
            ->orderByDesc('id_pedido');

        if ($desde) {
            $query->whereDate('fecha_pedido', '>=', $desde);
        }
        if ($hasta) {
            $query->whereDate('fecha_pedido', '<=', $hasta);
        }
        if ($estado) {
            $query->whereHas('estadoPedido', fn ($q) => $q->where('nombre_estado', $estado));
        }

        $items = $query->get();
        $montoAcumulado = round((float) $items->sum('monto_total'), 2);

        return [
            'tipo' => 'pedidos',
            'titulo' => 'Reporte de Pedidos',
            'columnas' => ['ID', 'Cliente', 'Estado', 'Cotización', 'Monto total', 'Pagado', 'Saldo', 'Fecha pedido', 'Entrega estimada'],
            'filas' => $items->map(function (Pedido $p) {
                $pagado = round((float) $p->pagos->sum('monto'), 2);
                $saldo = round(max(0, (float) $p->monto_total - $pagado), 2);

                return [
                    $p->id_pedido,
                    trim(($p->cliente?->usuario?->nombre ?? '').' '.($p->cliente?->usuario?->apellidos ?? '')),
                    $p->estadoPedido?->nombre_estado ?? '-',
                    ucfirst(str_replace('_', ' ', $p->cotizacion?->estado_cotizacion ?? '-')),
                    '$'.number_format((float) $p->monto_total, 2),
                    '$'.number_format($pagado, 2),
                    '$'.number_format($saldo, 2),
                    optional($p->fecha_pedido)->format('d/m/Y') ?? '-',
                    optional($p->fecha_entrega_estimada)->format('d/m/Y') ?? 'Por definir',
                ];
            })->all(),
            'total_registros' => $items->count(),
            'resumen' => [
                'Total pedidos' => $items->count(),
                'Monto total' => '$'.number_format($montoAcumulado, 2),
            ],
        ];
    }

    private function reportePagos(?string $desde, ?string $hasta): array
    {
        $query = Pago::with(['pedido.cliente.usuario'])->orderByDesc('id_pago');

        if ($desde) {
            $query->whereDate('fecha_pago', '>=', $desde);
        }
        if ($hasta) {
            $query->whereDate('fecha_pago', '<=', $hasta);
        }

        $items = $query->get();
        $totalIngresos = round((float) $items->sum('monto'), 2);

        return [
            'tipo' => 'pagos',
            'titulo' => 'Reporte de Pagos e Ingresos',
            'columnas' => ['ID Pago', 'ID Pedido', 'Cliente', 'Método de pago', 'Monto', 'Fecha de pago'],
            'filas' => $items->map(fn (Pago $p) => [
                $p->id_pago,
                '#'.$p->pedido_id,
                trim(($p->pedido?->cliente?->usuario?->nombre ?? '').' '.($p->pedido?->cliente?->usuario?->apellidos ?? '')),
                ucfirst($p->metodo_pago),
                '$'.number_format((float) $p->monto, 2),
                optional($p->fecha_pago)->format('d/m/Y H:i') ?? '-',
            ])->all(),
            'total_registros' => $items->count(),
            'resumen' => [
                'Total pagos' => $items->count(),
                'Ingresos totales' => '$'.number_format($totalIngresos, 2),
            ],
        ];
    }
}
