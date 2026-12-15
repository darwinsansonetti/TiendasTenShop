@extends('layout.layout_dashboard')

@section('title', 'Metas de Ventas por Sucursal')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2 me-1"
                         style="width:36px;height:36px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);">
                        <i class="bi bi-bullseye text-white" style="font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">Metas de Ventas</h4>
                        <p class="mb-0 text-muted" style="font-size:0.78rem;">Configuración mensual por sucursal</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.dashboard') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">Metas de Ventas</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        {{-- ================================================ --}}
        {{-- CARD FORMULARIO: NUEVA / EDITAR META --}}
        {{-- ================================================ --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header border-0 py-3"
                 style="background:linear-gradient(135deg,#8b5cf6 0%,#7c3aed 100%);">
                <h6 class="mb-0 fw-bold text-white" id="tituloFormMeta">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Meta Mensual
                </h6>
            </div>
            <div class="card-body">
                <form id="formMeta" method="POST" action="{{ route('cpanel.metas.sucursales.guardar') }}">
                    @csrf
                    <input type="hidden" name="meta_id" id="meta_id" value="">

                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Sucursal *</label>
                            <select name="sucursal_id" id="sucursal_id" class="form-select" required>
                                <option value="">-- Seleccione sucursal --</option>
                                @foreach($sucursales as $sucursal)
                                    <option value="{{ $sucursal->ID }}">{{ $sucursal->Nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Año *</label>
                            <select name="anio" id="anio" class="form-select" required>
                                @for($y = now()->year - 1; $y <= now()->year + 2; $y++)
                                    <option value="{{ $y }}" {{ $y == $anio ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Mes *</label>
                            <select name="mes" id="mes" class="form-select" required>
                                @php
                                    $meses = [
                                        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                                    ];
                                @endphp
                                @foreach($meses as $num => $nombre)
                                    <option value="{{ $num }}" {{ $num == now()->month ? 'selected' : '' }}>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Monto Meta (USD) *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="monto" id="monto" class="form-control"
                                       step="0.01" min="0" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary" id="btnGuardarMeta">
                            <i class="bi bi-save me-1"></i>Guardar Meta
                        </button>
                        <button type="button" class="btn btn-secondary d-none" id="btnCancelarEdicion">
                            <i class="bi bi-x-circle me-1"></i>Cancelar edición
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ================================================ --}}
        {{-- CARD LISTADO DE METAS --}}
        {{-- ================================================ --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 py-3"
                 style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="bi bi-list-ul me-2"></i>Metas Registradas
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <div class="input-group input-group-sm" style="width: 220px;">
                            <span class="input-group-text border-0" style="background:rgba(255,255,255,0.2);color:#fff;">
                                <i class="bi bi-search" style="font-size:0.75rem;"></i>
                            </span>
                            <input type="text" id="buscadorMetas" class="form-control form-control-sm border-0"
                                   placeholder="Buscar por sucursal..."
                                   style="background:rgba(255,255,255,0.2);color:#fff;font-size:0.78rem;">
                        </div>
                        <span class="badge rounded-pill"
                              style="background:rgba(255,255,255,0.25);color:#fff;font-size:0.78rem;">
                            {{ count($metasListado) }} metas
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaMetas">
                        <thead>
                            <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                                <th class="ps-4 py-3 text-muted fw-semibold" style="font-size:0.75rem;">SUCURSAL</th>
                                <th class="py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;">AÑO</th>
                                <th class="py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;">MES</th>
                                <th class="py-3 text-end text-muted fw-semibold" style="font-size:0.75rem;">MONTO META</th>
                                <th class="pe-4 py-3 text-center text-muted fw-semibold" style="font-size:0.75rem;width:140px;">ACCIÓN</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyMetas">
                            @forelse($metasListado as $meta)
                            <tr data-sucursal="{{ strtoupper($meta->SucursalNombre ?? '') }}">
                                <td class="ps-4 fw-semibold text-dark" style="font-size:0.88rem;">
                                    {{ $meta->SucursalNombre ?? 'N/A' }}
                                </td>
                                <td class="text-center text-muted">{{ $meta->Anio }}</td>
                                <td class="text-center text-muted">{{ $meses[$meta->Mes] ?? $meta->Mes }}</td>
                                <td class="text-end fw-bold" style="color:#1d4ed8;">
                                    ${{ number_format($meta->MontoMeta, 2) }}
                                </td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button"
                                                class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                                style="width:28px;height:28px;background:rgba(245,158,11,0.1);color:#d97706;border:1px solid rgba(245,158,11,0.25);"
                                                title="Editar"
                                                onclick="editarMeta({{ $meta->MetaId }}, {{ $meta->SucursalId }}, {{ $meta->Anio }}, {{ $meta->Mes }}, {{ $meta->MontoMeta }})">
                                            <i class="bi bi-pencil" style="font-size:0.75rem;"></i>
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                                style="width:28px;height:28px;background:rgba(220,38,38,0.1);color:#dc2626;border:1px solid rgba(220,38,38,0.25);"
                                                title="Eliminar"
                                                onclick="eliminarMeta({{ $meta->MetaId }})">
                                            <i class="bi bi-trash" style="font-size:0.75rem;"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No hay metas registradas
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ============================================
    // EDITAR META
    // ============================================
    function editarMeta(metaId, sucursalId, anio, mes, monto) {
        document.getElementById('meta_id').value = metaId;
        document.getElementById('sucursal_id').value = sucursalId;
        document.getElementById('anio').value = anio;
        document.getElementById('mes').value = mes;
        document.getElementById('monto').value = monto;

        document.getElementById('tituloFormMeta').innerHTML =
            '<i class="bi bi-pencil-square me-2"></i>Editar Meta Mensual';
        document.getElementById('btnCancelarEdicion').classList.remove('d-none');

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // ============================================
    // CANCELAR EDICIÓN
    // ============================================
    document.getElementById('btnCancelarEdicion')?.addEventListener('click', function() {
        document.getElementById('formMeta').reset();
        document.getElementById('meta_id').value = '';
        document.getElementById('tituloFormMeta').innerHTML =
            '<i class="bi bi-plus-circle me-2"></i>Nueva Meta Mensual';
        this.classList.add('d-none');
    });

    // ============================================
    // GUARDAR META (AJAX)
    // ============================================
    document.getElementById('formMeta')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        Swal.fire({
            title: 'Guardando...',
            text: 'Procesando meta',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('{{ route("cpanel.metas.sucursales.guardar") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Guardado!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                Swal.fire('Error', data.message || 'Error al guardar la meta', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Error al conectar con el servidor', 'error');
        });
    });

    // ============================================
    // ELIMINAR META
    // ============================================
    function eliminarMeta(metaId) {
        Swal.fire({
            title: '¿Eliminar meta?',
            text: 'Esta acción desactivará la meta',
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

                const url = '{{ route("cpanel.metas.sucursales.eliminar", ["id" => ":id"]) }}'
                    .replace(':id', metaId);

                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminada!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error', 'Error al eliminar la meta', 'error');
                });
            }
        });
    }

    // ============================================
    // BUSCADOR
    // ============================================
    document.getElementById('buscadorMetas')?.addEventListener('input', function() {
        const termino = this.value.toUpperCase().trim();
        const filas = document.querySelectorAll('#tbodyMetas tr');

        filas.forEach(fila => {
            const sucursal = (fila.dataset.sucursal || '').toUpperCase();
            fila.style.display = (termino === '' || sucursal.includes(termino)) ? '' : 'none';
        });
    });
</script>
@endsection