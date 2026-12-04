@extends('layout.layout_dashboard')

@section('title', 'TiendasTenShop | Ventas por vendedores')

@php
    use App\Helpers\FileHelper;
@endphp

@section('content')

<!--begin::App Content Header-->
<div class="app-content-header">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
      <div class="col-sm-6">
        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center rounded-2 me-1"
               style="width:36px;height:36px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);">
            <i class="bi bi-bar-chart text-white" style="font-size:1.1rem;"></i>
          </div>
          <div>
            <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">Ventas por Vendedores</h4>
            <p class="mb-0 text-muted" style="font-size:0.78rem;">Historial de ventas por empleado</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('cpanel.dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active" aria-current="page">Ventas por vendedores</li>
        </ol>
      </div>
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <div class="container-fluid">  
        
        <!-- Card de filtros -->
        <div class="card card-primary card-outline mb-4">
            <div class="card-body">
                <form action="{{ route('cpanel.empleados.ventas_diarias') }}" method="GET" id="filtroForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="fecha_inicio" class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>Fecha Inicio
                            </label>
                            <div class="input-group">
                                <input type="date" 
                                    class="form-control" 
                                    id="fecha_inicio" 
                                    name="fecha_inicio"
                                    value="{{ request('fecha_inicio', $fecha_inicio ?? now()->startOfMonth()->format('Y-m-d')) }}"
                                    required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="fecha_fin" class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>Fecha Fin
                            </label>
                            <div class="input-group">
                                <input type="date" 
                                    class="form-control" 
                                    id="fecha_fin" 
                                    name="fecha_fin"
                                    value="{{ request('fecha_fin', $fecha_fin ?? now()->format('Y-m-d')) }}"
                                    required>
                            </div>
                        </div>
                        
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Buscar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div> 

        @if($rankingVendedor && $rankingVendedor->count() > 0)
        <!-- Card de tabla -->
        <div class="card">
            <div class="card-header bg-white border-bottom">
                <div class="row g-2 align-items-center">
                    <!-- 🔍 BUSCADOR -->
                    <div class="col-md-6">
                        <div class="input-group input-group-sm" style="max-width: 320px;">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text"
                                   id="buscarVendedorVentas"
                                   class="form-control"
                                   placeholder="Buscar vendedor..."
                                   autocomplete="off"
                                   onkeyup="filtrarTablaVentasEmpleados()">
                            <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="limpiarBuscadorVentas()"
                                    title="Limpiar">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover mb-0" id="tablaVentasEmpleados">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2" class="text-center">Empleado</th>
                                <th width="120" class="text-center">Fecha</th>
                                <th width="200" class="text-center">Sucursal</th>
                                <th width="100" class="text-center">Vendidos</th>
                                <th width="120" class="text-center">Venta USD</th>
                                <th width="120" class="text-center">Venta Bs</th>
                                <th width="120" class="text-center">Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankingVendedor as $index => $venta)                                
                                @php
                                    $fotoPerfil = $venta->Vendedor['FotoPerfil'] ?? '';

                                    // Usamos el helper genérico
                                    $imgSrc = FileHelper::getOrDownloadFile(
                                        'images/usuarios/',                          // Carpeta
                                        $fotoPerfil,                                 // Archivo
                                        'assets/img/adminlte/img/default.png'        // Default
                                    );

                                    $busqueda = ($venta->Vendedor['NombreCompleto'] ?? '') . ' ' .
                                                ($venta->Vendedor['VendedorId'] ?? '') . ' ' .
                                                ($venta->SucursalNombre ?? '');
                                @endphp
                                <tr class="align-middle"
                                    data-buscador="{{ strtolower($busqueda) }}">

                                    <!-- Foto -->
                                    <td class="text-center">
                                        @if($venta->Vendedor && $venta->Vendedor['FotoPerfil'])
                                            <img src="{{ $imgSrc }}" 
                                                loading="lazy" 
                                                alt="{{ $venta->Vendedor['NombreCompleto'] ?? 'N/A' }}"
                                                class="rounded-circle border border-success" 
                                                style="width: 80px; height: 80px; object-fit: cover;">
                                        @endif
                                    </td>

                                    <!-- Nombre -->
                                    <td class="fw-bold">
                                        @if($venta->Vendedor)
                                            {{ $venta->Vendedor['NombreCompleto'] }}
                                            <br>
                                            <small class="text-muted">{{ $venta->Vendedor['VendedorId'] }}</small>
                                        @else
                                            <em class="text-muted">Sin vendedor</em>
                                        @endif
                                    </td>

                                    <!-- Fecha (sin hora) -->
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark">
                                            {{ \Carbon\Carbon::parse($venta->Fecha)->format('d/m/Y') }}
                                        </span>
                                    </td>

                                    <!-- Sucursal -->
                                    <td class="text-center fw-bold">
                                        {{ $venta->SucursalNombre ?? 'N/A' }}
                                    </td>

                                    <!-- Vendidos (Cantidad) -->
                                    <td class="text-center fw-bold">
                                        {{ number_format($venta->Cantidad, 0, ',', '.') }}
                                    </td>

                                    <!-- Venta USD -->
                                    <td class="text-center fw-bold text-success">
                                        $ {{ number_format($venta->TotalDivisa, 2, ',', '.') }}
                                    </td>

                                    <!-- Venta Bs -->
                                    <td class="text-center fw-bold text-success">
                                        Bs. {{ number_format($venta->TotalBs, 2, ',', '.') }}
                                    </td>

                                    <!-- Detalle -->
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('detalles-venta', [
                                                    'id' => $venta->UsuarioId,
                                                    'vti' => $venta->ID
                                                ]) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>  
        </div>
        
    @else
        <!-- Card vacío -->
        <div class="card">
            <div class="card-body text-center py-5">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-chart-bar fa-4x text-muted"></i>
                    </div>
                    <h3 class="empty-state-title mt-3">No hay ventas para mostrar</h3>
                    <p class="empty-state-subtitle">
                        No se encontraron ventas para el período seleccionado.
                    </p>
                </div>
            </div>
        </div>
    @endif
    </div>
</div>

@endsection

@section('js')

<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>

<!-- jsPDF y autoTable para PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // // Verificar si hay alguna sucursal seleccionada
        // const sucursalId = {{ session('sucursal_id', 0) }};

        // if (sucursalId === 0) {
        //     showToast('Seleccione una Sucursal', 'danger');
        // }

        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Validación de fechas
        document.getElementById('fecha_inicio').addEventListener('change', function() {
            var fechaFin = document.getElementById('fecha_fin');
            if (this.value > fechaFin.value) {
                fechaFin.value = this.value;
            }
        });
        
        document.getElementById('fecha_fin').addEventListener('change', function() {
            var fechaInicio = document.getElementById('fecha_inicio');
            if (this.value < fechaInicio.value) {
                fechaInicio.value = this.value;
            }
        });

        // ==========================
        // ORDENAR TABLA POR CLIC EN TH
        // ==========================
        (function() {
            const tabla = document.getElementById('tablaVentasEmpleados');
            if (!tabla) return;

            const ths = tabla.querySelectorAll('thead th');
            const tbody = tabla.querySelector('tbody');
            let ordenAscendente = true; // alterna asc/desc

            ths.forEach((th, index) => {
                const texto = th.textContent.trim().toLowerCase();

                // Evitar columnas que no queremos ordenar
                if (texto.includes('accion') || th.querySelector('input[type="checkbox"]') || texto.includes('imagen')) return;

                th.style.cursor = 'pointer';

                th.addEventListener('click', () => {
                    ordenarTabla(tabla, index, ordenAscendente);
                    ordenAscendente = !ordenAscendente;
                });
            });

            function ordenarTabla(tabla, index, asc = true) {
                const filas = Array.from(tbody.querySelectorAll('tr'));

                filas.sort((a, b) => {
                    const tdA = a.children[index];
                    const tdB = b.children[index];

                    if (!tdA || !tdB) return 0;

                    const textoA = extraerValorCelda(tdA);
                    const textoB = extraerValorCelda(tdB);

                    const numA = parseFloat(textoA.replace(/[^\d.-]/g, ''));
                    const numB = parseFloat(textoB.replace(/[^\d.-]/g, ''));

                    if (!isNaN(numA) && !isNaN(numB)) {
                        return asc ? numA - numB : numB - numA;
                    } else {
                        return asc ? textoA.localeCompare(textoB) : textoB.localeCompare(textoA);
                    }
                });

                filas.forEach(fila => tbody.appendChild(fila));
            }

            function extraerValorCelda(td) {

                // 1️⃣ PRIORIDAD ABSOLUTA: data-order (fechas, valores ocultos)
                if (td.dataset && td.dataset.order) {
                    return td.dataset.order;
                }

                // 2️⃣ Paralelo
                const paralelo = td.querySelector('[id^="paralelo-"]');
                if (paralelo) {
                    return paralelo.textContent.replace('P:', '').replace('$','').trim();
                }

                // 3️⃣ Precio
                const precio = td.querySelector('.precioPVP');
                if (precio) {
                    return precio.textContent.replace('$','').trim();
                }

                // 4️⃣ Badge (texto)
                const badge = td.querySelector('.badge');
                if (badge) {
                    return badge.textContent.trim();
                }

                // 5️⃣ Texto plano
                return td.textContent.trim();
            }

        })();

        // Atajo "/" para enfocar el buscador (agregado)
        const inputBuscar = document.getElementById('buscarVendedorVentas');
        if (inputBuscar) {
            document.addEventListener('keydown', function(e) {
                if (e.key === '/' && document.activeElement !== inputBuscar) {
                    e.preventDefault();
                    inputBuscar.focus();
                }
            });
            inputBuscar.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') e.preventDefault();
            });
        }
    });

    // ==========================
    // BUSCADOR DE VENDEDORES (agregado)
    // ==========================
    function normalizarTextoBusqueda(texto) {
        return (texto || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function filtrarTablaVentasEmpleados() {
        const input = document.getElementById('buscarVendedorVentas');
        const tabla = document.getElementById('tablaVentasEmpleados');
        if (!tabla || !input) return;

        const filtro = normalizarTextoBusqueda(input.value.trim());
        const filas = tabla.querySelectorAll('tbody tr');
        let visibles = 0;

        filas.forEach(fila => {
            if (fila.id === 'filaSinResultadosVentas') return;

            let textoBusqueda = fila.dataset.buscador || '';

            if (!textoBusqueda) {
                const celdas = fila.querySelectorAll('td');
                const vendedor = (celdas[1]?.textContent || '') + ' ' + (celdas[3]?.textContent || '');
                textoBusqueda = normalizarTextoBusqueda(vendedor);
            }

            const coincide = !filtro || textoBusqueda.includes(filtro);

            if (coincide) {
                fila.style.display = '';
                visibles++;
            } else {
                fila.style.display = 'none';
            }
        });

        manejarEstadoVacioVentas(visibles);
    }

    function limpiarBuscadorVentas() {
        const input = document.getElementById('buscarVendedorVentas');
        if (input) {
            input.value = '';
            filtrarTablaVentasEmpleados();
            input.focus();
        }
    }

    function manejarEstadoVacioVentas(visibles) {
        const tabla = document.getElementById('tablaVentasEmpleados');
        if (!tabla) return;

        let filaVacia = document.getElementById('filaSinResultadosVentas');

        if (visibles === 0) {
            if (!filaVacia) {
                filaVacia = document.createElement('tr');
                filaVacia.id = 'filaSinResultadosVentas';
                filaVacia.innerHTML = `
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="bi bi-search me-2"></i>
                        No se encontraron vendedores que coincidan con la búsqueda.
                    </td>
                `;
                tabla.querySelector('tbody').appendChild(filaVacia);
            }
        } else if (filaVacia) {
            filaVacia.remove();
        }
    }

</script>

<style>
    .avatar-sm {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-title {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .empty-state {
        max-width: 500px;
        margin: 0 auto;
    }
    
    .empty-state-icon {
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .table th {
        white-space: nowrap;
    }
    
    .badge.bg-opacity-10 {
        background-color: rgba(var(--bs-primary-rgb), 0.1);
    }
    
    @media print {
        .card-header, .card-footer, .btn-group, .app-content-header, .breadcrumb {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        .table {
            font-size: 11px;
        }
    }

    /* ===== ESTILOS PARA ZOOM DE IMAGENES ===== */
    .img-zoomable {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: zoom-in;
    }

    .img-zoomable:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    /* Overlay para zoom */
    .image-zoom-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        animation: fadeInOverlay 0.3s ease-out;
    }

    .image-zoom-container {
        position: relative;
        max-width: 90%;
        max-height: 90%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .image-zoom-container img {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        animation: zoomInImage 0.3s ease-out;
    }

    .image-zoom-close {
        position: absolute;
        top: -40px;
        right: -10px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
        z-index: 10000;
        text-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        background: rgba(0, 0, 0, 0.5);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .image-zoom-close:hover {
        color: #ff6b6b;
        background: rgba(0, 0, 0, 0.7);
    }

    .image-description {
        color: white;
        text-align: center;
        margin-top: 20px;
        font-size: 1.1rem;
        background: rgba(0, 0, 0, 0.7);
        padding: 10px 20px;
        border-radius: 8px;
        max-width: 80%;
    }

    /* Animaciones */
    @keyframes fadeInOverlay {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes zoomInImage {
        from {
            transform: scale(0.8);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Para tablets y móviles */
    @media (max-width: 768px) {
        .image-zoom-container {
            max-width: 95%;
        }
        
        .image-zoom-container img {
            max-height: 70vh;
        }
        
        .image-zoom-close {
            top: -35px;
            right: 0;
            font-size: 35px;
            width: 45px;
            height: 45px;
        }
        
        .image-description {
            font-size: 1rem;
            padding: 8px 16px;
            max-width: 90%;
        }
    }

    @media (max-width: 576px) {
        .image-zoom-container img {
            max-height: 60vh;
        }
        
        .image-zoom-close {
            top: -30px;
            font-size: 30px;
            width: 40px;
            height: 40px;
        }
        
        .image-description {
            font-size: 0.9rem;
            margin-top: 15px;
        }
    }

    /* Para impresión */
    @media print {
        .image-zoom-overlay {
            display: none !important;
        }
        
        .img-zoomable {
            cursor: default !important;
        }
    }

    /* Estilos para el modal de actualización */
    #modalActualizarPVP .modal-header {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
    }

    #resumenCambio {
        background-color: #f8f9fa;
        border-left: 4px solid #007bff;
    }

    .input-group-text {
        background-color: #e9ecef;
        font-weight: bold;
    }

    .form-control-lg {
        font-size: 1.25rem;
        font-weight: bold;
    }

    .badge.bg-light {
        border: 1px solid #dee2e6;
    }

    /* Estilo para el botón de actualizar */
    .btn-outline-warning:hover {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #000;
    }
</style>
@endsection