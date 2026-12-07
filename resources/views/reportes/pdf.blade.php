<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $reporte['titulo'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2c221e; }
        .header { border-bottom: 3px solid #4a2e1b; padding-bottom: 8px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; color: #4a2e1b; }
        .subtitle { font-size: 13px; color: #2e5e4e; margin-top: 2px; }
        .meta { font-size: 10px; color: #6c5a4e; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4a2e1b; color: #ffffff; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { border-bottom: 1px solid #dfd3c3; padding: 5px 8px; }
        tr:nth-child(even) td { background-color: #faf6f0; }
        .resumen { margin-top: 14px; padding: 8px 12px; background-color: #efe6da; border-left: 4px solid #2e5e4e; }
        .resumen span { margin-right: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">CARPINTERÍA — Sistema de Muebles Personalizados</div>
        <div class="subtitle">{{ $reporte['titulo'] }}</div>
        <div class="meta">Fecha de generación: {{ $fechaGeneracion }} | Registros: {{ $reporte['total_registros'] }}</div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($reporte['columnas'] as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($reporte['filas'] as $fila)
                <tr>
                    @foreach ($fila as $celda)
                        <td>{{ $celda }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($reporte['columnas']) }}" style="text-align: center; color: #6c5a4e;">
                        No existen registros para los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (!empty($reporte['resumen']))
        <div class="resumen">
            @foreach ($reporte['resumen'] as $k => $v)
                <span>{{ $k }}: {{ $v }}</span>
            @endforeach
        </div>
    @endif
</body>
</html>
