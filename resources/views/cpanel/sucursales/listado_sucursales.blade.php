@extends('layout.layout_dashboard')

@section('title', 'Listado de Sucursales')

@php
    use App\Helpers\FileHelper;
@endphp

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2 me-1"
                         style="width:36px;height:36px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);">
                        <i class="bi bi-buildings text-white" style="font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">Listado de Sucursales</h4>
                        <p class="mb-0 text-muted" style="font-size:0.78rem;">Consulta y gestión de sucursales registradas</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.dashboard') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Sucursales</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 py-3"
                 style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="bi bi-list-ul me-2"></i>Listado de Sucursales
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        {{-- ✅ BUSCADOR --}}
                        <div class="input-group input-group-sm" style="width: 220px;">
                            <span class="input-group-text border-0" style="background:rgba(255,255,255,0.2);color:#fff;">
                                <i class="bi bi-search" style="font-size:0.75rem;"></i>
                            </span>
                            <input type="text" 
                                   id="buscadorSucursales" 
                                   class="form-control form-control-sm border-0" 
                                   placeholder="Buscar por nombre..."
                                   style="background:rgba(255,255,255,0.2);color:#fff;font-size:0.78rem;"
                                   oninput="filtrarTabla()">
                        </div>
                        <a href="{{ route('cpanel.sucursales.crear') }}"
                            class="btn btn-light btn-sm fw-semibold"
                            style="font-size:0.78rem;background:rgba(255,255,255,0.25);color:#fff;border:1px solid rgba(255,255,255,0.35);">
                            <i class="bi bi-plus-circle me-1"></i>Nueva
                        </a>

                        <button type="button" class="btn btn-success btn-sm fw-semibold" onclick="exportarExcel()" style="font-size:0.78rem;">
                            <i class="bi bi-file-earmark-excel me-1"></i>Excel
                        </button>
                        <button type="button" class="btn btn-danger btn-sm fw-semibold" onclick="exportarPDF()" style="font-size:0.78rem;">
                            <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                        </button>

                        <span class="badge rounded-pill"
                            style="background:rgba(255,255,255,0.25);color:#fff;font-size:0.78rem;">
                            <span id="totalSucursalesVisibles">{{ $sucursales->count() }}</span> / {{ $sucursales->count() }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaSucursales">
                        <thead>
                            <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                                <th class="ps-4 py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;letter-spacing:.06em;">FOTO</th>
                                <th class="py-3 text-muted fw-semibold" style="font-size:0.75rem;letter-spacing:.06em;">NOMBRE</th>
                                <th class="py-3 text-muted fw-semibold" style="font-size:0.75rem;letter-spacing:.06em;">DIRECCIÓN</th>
                                <th class="py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;letter-spacing:.06em;">TIPO</th>
                                <th class="py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;letter-spacing:.06em;">ESTATUS</th>
                                <th class="pe-4 py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;letter-spacing:.06em;width:140px;">ACCIÓN</th>
                            </tr>
                        </thead>
                        <tbody id="tablaBody">
                            @forelse($sucursales as $sucursal)
                            @php
                                $imgSrc = FileHelper::getOrDownloadFile(
                                    'images/items/thumbs/',
                                    $sucursal->UrlFoto ?? '',
                                    'assets/img/adminlte/img/produc_default.jfif'
                                );

                                $tipo = (int)($sucursal->Tipo ?? 0);
                                switch ($tipo) {
                                    case 0:
                                        $tipoTexto = 'Oficina Administrativa';
                                        $tipoIcono = 'bi-building';
                                        $tipoStyle = 'background:rgba(139,92,246,0.1);color:#7c3aed;border:1px solid rgba(139,92,246,0.25)';
                                        break;
                                    case 1:
                                        $tipoTexto = 'Tienda / Sucursal';
                                        $tipoIcono = 'bi-shop';
                                        $tipoStyle = 'background:rgba(6,182,212,0.1);color:#0e7490;border:1px solid rgba(6,182,212,0.25)';
                                        break;
                                    case 2:
                                        $tipoTexto = 'Almacén';
                                        $tipoIcono = 'bi-box-seam';
                                        $tipoStyle = 'background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.25)';
                                        break;
                                    default:
                                        $tipoTexto = 'Desconocido';
                                        $tipoIcono = 'bi-question-circle';
                                        $tipoStyle = 'background:rgba(107,114,128,0.1);color:#374151;border:1px solid rgba(107,114,128,0.25)';
                                }
                            @endphp
                            <tr style="border-bottom:1px solid #f1f5f9;"
                                data-nombre="{{ strtoupper($sucursal->Nombre ?? '') }}">
                                <td class="ps-4 text-center" style="width:70px;">
                                    <div onclick="zoomImagen(this)"
                                        data-full-image="{{ $imgSrc }}"
                                        data-description="{{ $sucursal->Nombre ?? 'Sucursal' }}"
                                        style="width:45px; height:45px; min-width:45px; max-width:45px; min-height:45px; max-height:45px; margin:0 auto; border-radius:8px; overflow:hidden; background:#f8fafc; box-shadow:0 1px 3px rgba(0,0,0,.08); cursor:pointer; display:flex; align-items:center; justify-content:center;">
                                        <img src="{{ $imgSrc }}"
                                            loading="lazy"
                                            alt="{{ $sucursal->Nombre ?? 'Sucursal' }}"
                                            style="width:100%; height:100%; max-width:100%; max-height:100%; object-fit:contain; object-position:center; display:block; margin:0; padding:0; border:0;"
                                            onerror="this.src='{{ asset('assets/img/adminlte/img/produc_default.jfif') }}'">
                                    </div>
                                </td>
                                <td class="fw-semibold text-dark" style="font-size:0.88rem;">
                                    {{ $sucursal->Nombre ?? 'N/A' }}
                                </td>
                                <td class="text-muted" style="font-size:0.85rem;">
                                    {{ $sucursal->Direccion ?? 'Sin dirección' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold"
                                          style="{{ $tipoStyle }};font-size:0.75rem;">
                                        <i class="bi {{ $tipoIcono }} me-1"></i>{{ $tipoTexto }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if(($sucursal->EsActiva ?? 1) == 1)
                                        <span class="badge rounded-pill bg-success">Activa</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger">Inactiva</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('cpanel.sucursales.editar', $sucursal->ID) }}" 
                                           class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                           style="width:28px;height:28px;background:rgba(245,158,11,0.1);color:#d97706;border:1px solid rgba(245,158,11,0.25);"
                                           title="Editar" data-bs-toggle="tooltip">
                                            <i class="bi bi-pencil" style="font-size:0.75rem;"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                                style="width:28px;height:28px;background:rgba(220,38,38,0.1);color:#dc2626;border:1px solid rgba(220,38,38,0.25);"
                                                onclick="eliminarSucursal({{ $sucursal->ID }})"
                                                title="Eliminar" data-bs-toggle="tooltip">
                                            <i class="bi bi-trash" style="font-size:0.75rem;"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No hay sucursales registradas
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($sucursales->count() > 0)
            <div class="card-footer border-0 py-3 px-4"
                 style="background:#f8fafc;border-top:1px solid #e2e8f0 !important;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <small class="text-muted">
                        Mostrando <span id="totalSucursalesVisiblesFooter">{{ $sucursales->count() }}</span> de {{ $sucursales->count() }} sucursales
                    </small>
                </div>
            </div>
            @endif
        </div>

    </div>
</div>

@endsection

@section('js')
<script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ============================================
    // FILTRAR TABLA POR NOMBRE
    // ============================================
    function filtrarTabla() {
        const input = document.getElementById('buscadorSucursales');
        const filter = input.value.toUpperCase().trim();
        const tbody = document.getElementById('tablaBody');
        const rows = tbody.querySelectorAll('tr');

        const noDataRow = rows.length === 1 && rows[0].querySelector('td[colspan]');
        if (noDataRow) return;

        let visibles = 0;

        rows.forEach(row => {
            const nombre = (row.getAttribute('data-nombre') || '').toUpperCase();
            if (filter === '' || nombre.includes(filter)) {
                row.style.display = '';
                visibles++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('totalSucursalesVisibles').textContent = visibles;
        const footer = document.getElementById('totalSucursalesVisiblesFooter');
        if (footer) footer.textContent = visibles;
    }

    // ============================================
    // ZOOM DE IMAGEN
    // ============================================
    function zoomImagen(element) {
        const imgSrc = element.getAttribute('data-full-image') || '';
        const descripcion = element.getAttribute('data-description') || 'Sucursal';

        Swal.fire({
            title: descripcion,
            imageUrl: imgSrc,
            imageWidth: 400,
            imageHeight: 400,
            imageAlt: descripcion,
            showCloseButton: true,
            showConfirmButton: false,
            customClass: {
                image: 'rounded-3 shadow-lg'
            }
        });
    }

    // ============================================
    // ELIMINAR SUCURSAL
    // ============================================
    function eliminarSucursal(sucursalId) {
        Swal.fire({
            title: '¿Eliminar sucursal?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Eliminando...',
                    text: 'Procesando solicitud',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                const url = '{{ route("cpanel.sucursales.eliminar", ["id" => ":id"]) }}'
                    .replace(':id', sucursalId);

                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminada!',
                            text: data.message,
                            timer: 3000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Error al eliminar la sucursal', 'error');
                });
            }
        });
    }

    // ============================================
    // EXPORTAR A EXCEL (sin columna ID)
    // ============================================
    function exportarExcel() {
        try {
            const tbody = document.getElementById('tablaBody');
            const rows = tbody.querySelectorAll('tr:not([style*="display: none"])');

            if (!rows.length || rows[0].querySelector('td[colspan]')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin datos',
                    text: 'No hay sucursales para exportar',
                    confirmButtonColor: '#d97706'
                });
                return;
            }

            const data = [['NOMBRE', 'DIRECCIÓN', 'TIPO', 'ESTATUS']];

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length < 5) return;

                // cells[0]=foto, [1]=Nombre, [2]=Dirección, [3]=Tipo, [4]=Estatus
                data.push([
                    cells[1]?.textContent?.trim() || '',
                    cells[2]?.textContent?.trim() || '',
                    cells[3]?.textContent?.trim() || '',
                    cells[4]?.textContent?.trim() || ''
                ]);
            });

            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet(data);

            ws['!cols'] = [
                { wch: 30 },
                { wch: 50 },
                { wch: 25 },
                { wch: 15 }
            ];

            XLSX.utils.book_append_sheet(wb, ws, 'Sucursales');

            const fecha = new Date().toISOString().slice(0,10);
            XLSX.writeFile(wb, `sucursales_${fecha}.xlsx`);

            Swal.fire({
                icon: 'success',
                title: 'Excel generado',
                text: `Se exportaron ${rows.length} sucursales`,
                timer: 2000,
                showConfirmButton: false
            });

        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al generar el Excel: ' + error.message,
                confirmButtonColor: '#dc2626'
            });
        }
    }

    // ============================================
    // EXPORTAR A PDF (sin columna ID)
    // ============================================
    function exportarPDF() {
        try {
            const tbody = document.getElementById('tablaBody');
            const rows = tbody.querySelectorAll('tr:not([style*="display: none"])');

            if (!rows.length || rows[0].querySelector('td[colspan]')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin datos',
                    text: 'No hay sucursales para exportar',
                    confirmButtonColor: '#d97706'
                });
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('landscape', 'mm', 'a4');

            doc.setFontSize(14);
            doc.text('Listado de Sucursales', 14, 15);
            doc.setFontSize(9);
            doc.text(`Fecha: ${new Date().toLocaleString('es-ES')}`, 14, 22);

            const headers = ['NOMBRE', 'DIRECCIÓN', 'TIPO', 'ESTATUS'];
            const data = [];

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length < 5) return;

                data.push([
                    cells[1]?.textContent?.trim() || '',
                    cells[2]?.textContent?.trim() || '',
                    cells[3]?.textContent?.trim() || '',
                    cells[4]?.textContent?.trim() || ''
                ]);
            });

            doc.autoTable({
                head: [headers],
                body: data,
                startY: 30,
                theme: 'grid',
                headStyles: {
                    fillColor: [245, 158, 11],
                    textColor: 255,
                    fontSize: 8,
                    fontStyle: 'bold'
                },
                bodyStyles: {
                    fontSize: 7,
                    cellPadding: 2
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                },
                margin: { top: 35 },
                columnStyles: {
                    0: { cellWidth: 50 },
                    1: { cellWidth: 100 },
                    2: { cellWidth: 30 },
                    3: { cellWidth: 30 }
                }
            });

            const totalPaginas = doc.internal.getNumberOfPages();
            for (let i = 1; i <= totalPaginas; i++) {
                doc.setPage(i);
                doc.setFontSize(7);
                doc.text(`Página ${i} de ${totalPaginas}`, doc.internal.pageSize.width - 25, doc.internal.pageSize.height - 10);
                doc.text(`Generado: ${new Date().toLocaleString('es-VE')}`, 14, doc.internal.pageSize.height - 10);
            }

            const fecha = new Date().toISOString().slice(0,10);
            doc.save(`sucursales_${fecha}.pdf`);

            Swal.fire({
                icon: 'success',
                title: 'PDF generado',
                text: `Se exportaron ${rows.length} sucursales`,
                timer: 2000,
                showConfirmButton: false
            });

        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al generar el PDF: ' + error.message,
                confirmButtonColor: '#dc2626'
            });
        }
    }
</script>
@endsection

@push('styles')
<style>
    #tablaSucursales tbody tr:hover { background: #f8fafc; }

    /* ✅ Miniatura fija con recorte — forzado con !important */
    #tablaSucursales .sucursal-thumb-wrapper {
        width: 45px !important;
        height: 45px !important;
        min-width: 45px !important;
        max-width: 45px !important;
        min-height: 45px !important;
        max-height: 45px !important;
        margin: 0 auto !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        background: #f1f5f9 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08) !important;
        cursor: pointer !important;
        display: block !important;
        transition: box-shadow .18s ease !important;
        flex-shrink: 0 !important;
    }

    #tablaSucursales .sucursal-thumb-wrapper:hover {
        box-shadow: 0 3px 10px rgba(0, 0, 0, .18) !important;
    }

    #tablaSucursales .sucursal-thumb-img {
        width: 45px !important;
        height: 45px !important;
        max-width: 45px !important;
        max-height: 45px !important;
        object-fit: cover !important;
        object-position: center !important;
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
    }

    #buscadorSucursales::placeholder {
        color: rgba(255,255,255,0.6);
    }

    #buscadorSucursales:focus {
        background: rgba(255,255,255,0.3) !important;
        color: #fff;
        outline: none;
        box-shadow: none;
    }
</style>
@endpush