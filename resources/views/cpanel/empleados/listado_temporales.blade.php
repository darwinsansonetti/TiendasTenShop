@extends('layout.layout_dashboard')

@section('title', 'Empleados Temporales')

@php
    use Carbon\Carbon;
    $hdrBg = 'linear-gradient(135deg,#8b5cf6 0%,#6d28d9 100%)';
    $hdrIcon = 'person-badge';
    $hdrTitle = 'Empleados Temporales';
    $hdrSubtitle = 'Gestión de solicitudes de empleo temporal';
@endphp

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2 me-1"
                         style="width:36px;height:36px;background:{{ $hdrBg }};">
                        <i class="bi bi-{{ $hdrIcon }} text-white" style="font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">{{ $hdrTitle }}</h4>
                        <p class="mb-0 text-muted" style="font-size:0.78rem;">{{ $hdrSubtitle }}</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.dashboard') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="#">Equipo</a></li>
                    <li class="breadcrumb-item active">Empleados Temporales</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Filtros --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header border-0 py-3" style="background:{{ $hdrBg }};">
                <h6 class="mb-0 fw-bold text-white">
                    <i class="bi bi-funnel me-2"></i>Filtros
                </h6>
            </div>
            <div class="card-body py-3">
                <form method="GET" action="{{ route('cpanel.empleados.lista_empleados_temporales') }}">
                    <div class="row align-items-end g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:0.85rem;">Estatus</label>
                            <select name="estatus" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="todos" {{ $filtroEstatus == 'todos' ? 'selected' : '' }}>Todos</option>
                                <option value="0" {{ $filtroEstatus == '0' ? 'selected' : '' }}>Pendientes</option>
                                <option value="1" {{ $filtroEstatus == '1' ? 'selected' : '' }}>Aprobados</option>
                                <option value="2" {{ $filtroEstatus == '2' ? 'selected' : '' }}>Rechazados</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-search me-1"></i>Filtrar
                            </button>
                        </div>
                        <div class="col-md-6 text-end">
                            <button type="button" class="btn btn-sm btn-success me-2" onclick="exportarExcel()">
                                <i class="bi bi-file-earmark-excel me-1"></i>Excel
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="exportarPDF()">
                                <i class="bi bi-file-pdf me-1"></i>PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 py-3" style="background:{{ $hdrBg }};">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="bi bi-list-ul me-2"></i>Listado de Solicitudes
                        <span class="badge bg-white ms-2 fw-semibold" style="color:#6d28d9;">
                            {{ $temporales->count() }}
                        </span>
                    </h6>
                    <div class="d-flex gap-2">
                        @if($temporales->count() > 0)
                        <button type="button" class="btn btn-sm fw-semibold text-white" 
                                style="background:rgba(239,68,68,0.8);border:1px solid rgba(255,255,255,0.3);font-size:0.78rem;"
                                onclick="eliminarTodos()">
                            <i class="bi bi-trash3 me-1"></i> Eliminar Todos
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height:600px;overflow-y:auto;">
                    <table class="table table-hover align-middle mb-0" id="tablaTemporales">
                        <thead>
                            <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;position:sticky;top:0;z-index:10;">
                                <th class="ps-4 py-3 text-muted fw-semibold" style="font-size:0.75rem;">NOMBRE Y CÉDULA</th>
                                <th class="py-3 text-muted fw-semibold" style="font-size:0.75rem;">CONTACTO</th>
                                <th class="py-3 text-muted fw-semibold" style="font-size:0.75rem;">DATOS BANCARIOS</th>
                                <th class="py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;">ESTATUS</th>
                                <th class="py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;">ACTIVO</th>
                                <th class="pe-4 py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;width:150px;">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($temporales as $temp)
                                @php
                                    $estatus = $estatusMap[$temp->Estatus] ?? ['texto' => 'Desconocido', 'clase' => 'secondary'];
                                    $badgeStyle = match($temp->Estatus) {
                                        0 => 'background:rgba(245,158,11,0.1);color:#92400e;border:1px solid rgba(245,158,11,0.25)',
                                        1 => 'background:rgba(16,185,129,0.1);color:#059669;border:1px solid rgba(16,185,129,0.25)',
                                        2 => 'background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.25)',
                                        default => 'background:rgba(107,114,128,0.1);color:#374151;border:1px solid rgba(107,114,128,0.25)'
                                    };
                                @endphp
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td class="ps-4">
                                        <div class="fw-semibold text-dark">{{ $temp->Nombres }} {{ $temp->Apellidos }}</div>
                                        <small class="text-muted"><i class="bi bi-person-vcard me-1"></i>{{ $temp->Cedula }}</small>
                                    </td>
                                    <td>
                                        <div class="small"><i class="bi bi-telephone me-1"></i>{{ $temp->TelefonoContacto }}</div>
                                        <small class="text-muted text-truncate d-inline-block" style="max-width:200px;" title="{{ $temp->Direccion }}">{{ $temp->Direccion }}</small>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold">{{ $temp->Banco }}</div>
                                        <small class="text-muted">{{ $temp->TipoCuenta }}: {{ $temp->NumeroCuenta }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill px-2 py-1 fw-semibold" style="{{ $badgeStyle }};font-size:0.75rem;">
                                            {{ $estatus['texto'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $temp->EsActivo ? 'success' : 'secondary' }}" style="font-size:0.75rem;">
                                            {{ $temp->EsActivo ? 'Sí' : 'No' }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            {{-- Aprobar / Rechazar --}}
                                            @if($temp->Estatus == 0)
                                                <button class="btn btn-sm btn-outline-success" onclick="cambiarEstatus({{ $temp->Id }}, 1)" title="Aprobar">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="cambiarEstatus({{ $temp->Id }}, 2)" title="Rechazar">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            @endif

                                            {{-- Eliminar --}}
                                            <form action="{{ route('cpanel.empleados.temporales.eliminar', $temp->Id) }}" method="POST" class="d-inline" onsubmit="confirmarEliminar(event, this);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-dark" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox me-2"></i>No hay solicitudes registradas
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const datosTemporales = @json($temporales);

    function cambiarEstatus(id, estatus) {
        const texto = estatus === 1 ? 'aprobar' : 'rechazar';
        Swal.fire({
            title: `¿${texto.charAt(0).toUpperCase() + texto.slice(1)} solicitud?`,
            text: "El estatus de la solicitud cambiará.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: estatus === 1 ? '#059669' : '#dc2626',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Sí, ${texto}`,
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`{{ url('cpanel/empleados/temporales') }}/${id}/estatus`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ estatus: estatus })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('¡Hecho!', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            }
        });
    }

    function toggleActivo(id) {
        fetch(`{{ url('cpanel/empleados/temporales') }}/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('¡Hecho!', data.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    }

    function confirmarEliminar(event, form) {
        event.preventDefault();
        Swal.fire({
            title: '¿Eliminar solicitud?',
            text: "Esta acción no se puede deshacer.",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    function exportarExcel() {
        // 1. Construir la data limpia
        const datosExcel = datosTemporales.map(temp => ({
            'Nombre Completo': `${temp.Nombres} ${temp.Apellidos}`,
            'Cédula': temp.Cedula,
            'Teléfono': temp.TelefonoContacto,
            'Dirección': temp.Direccion,
            'Banco': temp.Banco,
            'Nro de Cuenta': temp.NumeroCuenta,
            'Tipo de Cuenta': temp.TipoCuenta,
            'Estatus': temp.Estatus === 0 ? 'Pendiente' : (temp.Estatus === 1 ? 'Aprobado' : 'Rechazado'),
            'Activo': temp.EsActivo ? 'Sí' : 'No'
        }));

        // 2. Crear el libro y la hoja
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.json_to_sheet(datosExcel);

        // 3. Ajustar el ancho de las columnas para que se lean bien
        ws['!cols'] = [
            { wch: 30 }, // Nombre
            { wch: 15 }, // Cédula
            { wch: 15 }, // Teléfono
            { wch: 40 }, // Dirección
            { wch: 25 }, // Banco
            { wch: 25 }, // Cuenta
            { wch: 15 }, // Tipo
            { wch: 15 }, // Estatus
            { wch: 10 }  // Activo
        ];

        XLSX.utils.book_append_sheet(wb, ws, 'Temporales');
        XLSX.writeFile(wb, `EmpleadosTemporales_${new Date().toISOString().slice(0,10)}.xlsx`);
    }

    function exportarPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('landscape');

        // 1. Título y fecha
        doc.setFontSize(16);
        doc.setTextColor(139, 92, 246);
        doc.text('Listado de Empleados Temporales', 14, 15);
        
        doc.setFontSize(10);
        doc.setTextColor(100, 100, 100);
        doc.text(`Generado: ${new Date().toLocaleString('es-VE')}`, 14, 22);

        // 2. Preparar los datos (filas y cabeceras)
        const bodyData = datosTemporales.map(temp => [
            `${temp.Nombres} ${temp.Apellidos}`,
            temp.Cedula,
            temp.TelefonoContacto,
            temp.Direccion,
            temp.Banco,
            temp.NumeroCuenta,
            temp.TipoCuenta
        ]);

        // 3. Generar la tabla con autoTable
        doc.autoTable({
            head: [['Nombre Completo', 'Cédula', 'Teléfono', 'Dirección', 'Banco', 'Nro. Cuenta', 'Tipo']],
            body: bodyData,
            startY: 30,
            theme: 'grid',
            headStyles: { fillColor: [139, 92, 246], fontSize: 9 },
            styles: { fontSize: 8, cellPadding: 2 },
            columnStyles: {
                0: { cellWidth: 50 }, // Nombre
                1: { cellWidth: 25 }, // Cédula
                2: { cellWidth: 25 }, // Teléfono
                3: { cellWidth: 70 }, // Dirección
                4: { cellWidth: 40 }, // Banco
                5: { cellWidth: 40 }, // Cuenta
                6: { cellWidth: 20 }  // Tipo
            }
        });

        doc.save(`EmpleadosTemporales_${new Date().toISOString().slice(0,10)}.pdf`);
    }

    function eliminarTodos() {
        Swal.fire({
            title: '¿Eliminar TODOS los registros?',
            html: "Estás a punto de borrar <strong>todas las solicitudes</strong> de empleados temporales.<br><br>Esta acción <strong>no se puede deshacer</strong>.",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, eliminar todo',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Creamos un formulario dinámico para enviar la petición DELETE
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("cpanel.empleados.temporales.eliminar_todos") }}';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                
                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endsection

@push('styles')
<style>
    #tablaTemporales tbody tr:hover { background: #f8fafc; }
</style>
@endpush