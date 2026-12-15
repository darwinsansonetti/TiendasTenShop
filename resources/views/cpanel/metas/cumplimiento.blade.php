@extends('layout.layout_dashboard')

@section('title', 'Cumplimiento de Metas')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2 me-1"
                         style="width:36px;height:36px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);">
                        <i class="bi bi-graph-up-arrow text-white" style="font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">Cumplimiento de Metas</h4>
                        <p class="mb-0 text-muted" style="font-size:0.78rem;">Ventas vs Meta mensual por sucursal</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.dashboard') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.metas.sucursales.index') }}">Metas de Ventas</a></li>
                    <li class="breadcrumb-item active">Cumplimiento</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        {{-- Filtros --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header border-0 py-3"
                 style="background:linear-gradient(135deg,#3b82f6 0%,#1d4ed8 100%);">
                <h6 class="mb-0 fw-bold text-white">
                    <i class="bi bi-funnel me-2"></i>Filtros del Período
                </h6>
            </div>
            <div class="card-body py-3">
                <form method="GET" action="{{ route('cpanel.metas.cumplimiento') }}">
                    <div class="row align-items-end g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:0.85rem;">Año</label>
                            <select name="anio" class="form-select">
                                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}" {{ $y == $anio ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:0.85rem;">Mes</label>
                            <select name="mes" class="form-select">
                                @php
                                    $meses = [
                                        1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',
                                        5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',
                                        9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'
                                    ];
                                @endphp
                                @foreach($meses as $num => $nombre)
                                    <option value="{{ $num }}" {{ $num == $mes ? 'selected' : '' }}>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn w-100 fw-semibold"
                                    style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);color:#fff;font-size:0.85rem;">
                                <i class="bi bi-search me-1"></i>Consultar
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-success w-100 fw-semibold" onclick="exportarExcel()" style="font-size:0.85rem;">
                                <i class="bi bi-file-earmark-excel me-1"></i>Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- KPIs globales --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">Meta Total</small>
                        <h4 class="fw-bold mb-0 text-primary">${{ number_format($totales['meta'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">Venta Real</small>
                        <h4 class="fw-bold mb-0 text-success">${{ number_format($totales['venta'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">Diferencia</small>
                        <h4 class="fw-bold mb-0 {{ $totales['diferencia'] >= 0 ? 'text-success' : 'text-danger' }}">
                            ${{ number_format($totales['diferencia'], 2) }}
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">Cumplimiento Global</small>
                        <h4 class="fw-bold mb-0 {{ $porcentajeGlobal >= 100 ? 'text-success' : ($porcentajeGlobal >= 50 ? 'text-warning' : 'text-danger') }}">
                            {{ number_format($porcentajeGlobal, 1) }}%
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 py-3"
                 style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);">
                <h6 class="mb-0 fw-bold text-white">
                    <i class="bi bi-table me-2"></i>Detalle por Sucursal
                    <span class="badge rounded-pill ms-2"
                          style="background:rgba(255,255,255,0.25);color:#fff;font-size:0.78rem;">
                        {{ count($resultado) }} sucursales
                    </span>
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaCumplimiento">
                        <thead>
                            <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                                <th class="ps-4 py-3 text-muted fw-semibold" style="font-size:0.75rem;">SUCURSAL</th>
                                <th class="py-3 text-end text-muted fw-semibold" style="font-size:0.75rem;">META</th>
                                <th class="py-3 text-end text-muted fw-semibold" style="font-size:0.75rem;">VENTA REAL</th>
                                <th class="py-3 text-end text-muted fw-semibold" style="font-size:0.75rem;">DIFERENCIA</th>
                                <th class="pe-4 py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;width:180px;">CUMPLIMIENTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resultado as $item)
                            @php
                                $porc = $item->Porcentaje;
                                $porcBarra = min($porc, 100);
                                $colorBarra = $porc >= 100 ? 'bg-success' : ($porc >= 50 ? 'bg-warning' : 'bg-danger');
                                $colorTexto = $porc >= 100 ? 'text-success' : ($porc >= 50 ? 'text-warning' : 'text-danger');
                            @endphp
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">{{ $item->SucursalNombre }}</td>
                                <td class="text-end">${{ number_format($item->MontoMeta, 2) }}</td>
                                <td class="text-end fw-bold text-success">${{ number_format($item->VentaTotal, 2) }}</td>
                                <td class="text-end fw-semibold {{ $item->Diferencia >= 0 ? 'text-success' : 'text-danger' }}">
                                    ${{ number_format($item->Diferencia, 2) }}
                                </td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="fw-bold {{ $colorTexto }}">{{ number_format($porc, 1) }}%</span>
                                        <div class="progress mt-1" style="height:8px;width:140px;">
                                            <div class="progress-bar {{ $colorBarra }}" style="width: {{ $porcBarra }}%;"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No hay metas registradas para este período
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('js')
<script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function exportarExcel() {
        const tabla = document.getElementById('tablaCumplimiento');
        const rows = tabla.querySelectorAll('tbody tr');
        const data = [['SUCURSAL', 'META', 'VENTA REAL', 'DIFERENCIA', 'CUMPLIMIENTO %']];

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 5) return;

            data.push([
                cells[0].textContent.trim(),
                parseFloat(cells[1].textContent.replace(/[$,]/g, '')) || 0,
                parseFloat(cells[2].textContent.replace(/[$,]/g, '')) || 0,
                parseFloat(cells[3].textContent.replace(/[$,]/g, '')) || 0,
                parseFloat(cells[4].textContent.replace('%', '').trim()) || 0
            ]);
        });

        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        ws['!cols'] = [{wch:30},{wch:15},{wch:15},{wch:15},{wch:15}];
        XLSX.utils.book_append_sheet(wb, ws, 'Cumplimiento');
        XLSX.writeFile(wb, `cumplimiento_metas_{{ $anio }}_{{ $mes }}.xlsx`);
    }
</script>
@endsection