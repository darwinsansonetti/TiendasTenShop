<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verificación de Pago Móvil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Favicons-->
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.ico') }}" type="image/x-icon">
    
    <style>
        :root {
            --ts-bg: #f1f5f9;
            --ts-surface: #ffffff;
            --ts-border: #e2e8f0;
            --ts-text: #0f172a;
            --ts-muted: #64748b;
            --ts-primary: #4f46e5;
            --ts-primary-2: #7c3aed;
            --ts-success: #059669;
            --ts-danger: #dc2626;
            --ts-warning: #d97706;
            --ts-radius: 18px;
        }

        * { box-sizing: border-box; }

        body {
            background:
                radial-gradient(1200px 600px at 10% -10%, rgba(99,102,241,.14), transparent 60%),
                radial-gradient(1000px 500px at 110% 10%, rgba(124,58,237,.12), transparent 55%),
                var(--ts-bg);
            min-height: 100vh;
            padding: 26px 18px 50px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--ts-text);
        }

        .wrapper { max-width: 1440px; margin: 0 auto; }

        /* ================= HEADER ================= */
        .topbar {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #4c1d95 100%);
            border-radius: var(--ts-radius);
            padding: 18px 24px;
            margin-bottom: 22px;
            box-shadow: 0 18px 40px -18px rgba(49, 46, 129, .65);
            position: relative;
            overflow: hidden;
        }
        .topbar::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(600px 180px at 85% -20%, rgba(255,255,255,.18), transparent 70%);
            pointer-events: none;
        }
        .topbar h3 {
            color: #fff;
            margin: 0;
            font-weight: 700;
            font-size: 1.12rem;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: .2px;
        }
        .topbar h3 .bi { font-size: 1.3rem; opacity: .95; }
        .topbar small {
            color: rgba(255,255,255,.72);
            display: block;
            margin-top: 4px;
            font-size: .78rem;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.18);
            padding: 8px 14px;
            border-radius: 14px;
            backdrop-filter: blur(6px);
        }
        .user-chip .avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg,#8b5cf6,#6366f1);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: .9rem;
            box-shadow: 0 4px 12px rgba(99,102,241,.4);
        }
        .user-info { color: #fff; line-height: 1.15; }
        .user-info .label { font-size: .68rem; opacity: .7; text-transform: uppercase; letter-spacing: .08em; }
        .user-info .name { font-size: .86rem; font-weight: 600; }

        .btn-logout {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            color: #fff;
            font-weight: 600;
            font-size: .78rem;
            padding: 8px 14px;
            border-radius: 10px;
            transition: all .2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-logout:hover { background: rgba(255,255,255,.24); color: #fff; }

        /* ================= KPI STRIP ================= */
        .kpi-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }
        .kpi-card {
            background: var(--ts-surface);
            border: 1px solid var(--ts-border);
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 6px 18px -10px rgba(15,23,42,.18);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 12px 26px -12px rgba(15,23,42,.25); }
        .kpi-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .kpi-icon.violet { background: #ede9fe; color: #6d28d9; }
        .kpi-icon.green  { background: #d1fae5; color: #047857; }
        .kpi-icon.amber  { background: #fef3c7; color: #b45309; }
        .kpi-icon.blue   { background: #dbeafe; color: #1d4ed8; }
        .kpi-meta { line-height: 1.15; min-width: 0; }
        .kpi-meta .k-label { font-size: .68rem; text-transform: uppercase; letter-spacing: .08em; color: var(--ts-muted); font-weight: 700; }
        .kpi-meta .k-value { font-size: 1.05rem; font-weight: 700; color: var(--ts-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .kpi-meta .k-sub { font-size: .72rem; color: var(--ts-muted); }

        /* ================= CARDS ================= */
        .card-section {
            background: var(--ts-surface);
            border-radius: var(--ts-radius);
            overflow: hidden;
            box-shadow: 0 10px 30px -18px rgba(15,23,42,.35);
            border: 1px solid var(--ts-border);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .card-section .section-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--ts-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            background: linear-gradient(180deg, #fbfcff, #f8fafc);
        }
        .section-title {
            display: flex; align-items: center; gap: 10px;
            font-weight: 700; color: #1e293b; margin: 0; font-size: .92rem;
        }
        .section-title .icon-wrap {
            width: 32px; height: 32px; border-radius: 10px;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .9rem;
            box-shadow: 0 4px 10px -4px rgba(99,102,241,.6);
        }
        .card-section .section-body { padding: 22px; flex: 1; }

        /* ================= FORM ================= */
        .form-label {
            font-size: .78rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #e2e8f0;
            font-size: .86rem;
            padding: .5rem .75rem;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139,92,246,.15);
        }
        .form-control[readonly] { background: #f8fafc; }
        .form-section-divider {
            display: flex; align-items: center; gap: 10px;
            margin: 8px 0 4px;
            color: var(--ts-muted);
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            font-weight: 700;
        }
        .form-section-divider::after {
            content: ""; flex: 1; height: 1px; background: var(--ts-border);
        }

        .btn-primary-ts {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            padding: .55rem 1.15rem;
            font-size: .86rem;
            box-shadow: 0 8px 18px -10px rgba(99,102,241,.85);
            transition: transform .15s, box-shadow .15s;
        }
        .btn-primary-ts:hover { color:#fff; transform: translateY(-1px); box-shadow: 0 12px 22px -10px rgba(99,102,241,.95); }
        .btn-primary-ts:disabled { opacity:.7; transform:none; }

        .btn-soft {
            background: #f1f5f9;
            border: 1px solid var(--ts-border);
            color: #475569;
            font-weight: 600;
            border-radius: 10px;
            padding: .55rem 1.05rem;
            font-size: .86rem;
        }
        .btn-soft:hover { background: #e2e8f0; color: #1e293b; }

        /* ================= TABLE ================= */
        .table-pagos thead th {
            font-size: .66rem;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #64748b;
            font-weight: 700;
            border-bottom: 1px solid var(--ts-border);
            padding: 12px 14px;
            background: #f8fafc;
            white-space: nowrap;
        }
        .table-pagos tbody td {
            font-size: .82rem;
            padding: 12px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-pagos tbody tr:hover { background: #f8fafc; }
        .table-pagos code {
            background: #eef2ff;
            color: #4338ca;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: .72rem;
            font-weight: 700;
        }

        .stat-badge {
            background: #eef2ff;
            color: #4338ca;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 1px solid #e0e7ff;
        }
        .stat-badge.success {
            background: #d1fae5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #94a3b8;
        }
        .empty-state i { font-size: 2.6rem; opacity: .45; display: block; margin-bottom: 10px; }

        .table-scroll {
            max-height: 500px;
            overflow-y: auto;
            scrollbar-width: thin;
        }
        .table-scroll::-webkit-scrollbar { width: 8px; }
        .table-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }

        /* ================= MODAL BASE ================= */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 25px 60px -20px rgba(15,23,42,.45);
        }
        .modal-header.ts-modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
            border-bottom: none;
            padding: 18px 22px;
        }
        .modal-header.ts-modal-header .modal-title { font-weight: 700; font-size: .95rem; }

        @media (max-width: 992px) {
            .card-section { margin-bottom: 18px; }
            .user-info { text-align: left; }
            .topbar { padding: 16px; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    {{-- ============================================ --}}
    {{-- HEADER --}}
    {{-- ============================================ --}}
    <div class="topbar">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h3>
                    <i class="bi bi-credit-card-2-front"></i>
                    Verificación de Pago Móvil
                </h3>
                <small>Consulta bancaria en tiempo real · Banco de Venezuela</small>
            </div>

            @auth
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="user-chip">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->NombreCompleto ?? 'U', 0, 1)) }}</div>
                    <div class="user-info">
                        <div class="label">Sesión activa</div>
                        <div class="name">{{ Auth::user()->NombreCompleto }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- KPI STRIP (resumen rápido) --}}
    {{-- ============================================ --}}
    <div class="kpi-strip">
        <div class="kpi-card">
            <div class="kpi-icon blue"><i class="bi bi-receipt"></i></div>
            <div class="kpi-meta">
                <div class="k-label">Pagos verificados hoy</div>
                <div class="k-value">{{ $totalPagosHoy ?? 0 }}</div>
                <div class="k-sub">de la sucursal activa</div>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-icon green"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-meta">
                <div class="k-label">Monto total hoy</div>
                <div class="k-value">Bs. {{ number_format($totalMontoHoy ?? 0, 2, ',', '.') }}</div>
                <div class="k-sub">verificados en el día</div>
            </div>
        </div>

        @if($metaActual > 0)
        <div class="kpi-card">
            <div class="kpi-icon violet"><i class="bi bi-bullseye"></i></div>
            <div class="kpi-meta">
                <div class="k-label">Meta del mes</div>
                <div class="k-value">{{ number_format($porcentajeMeta, 1) }}%</div>
                <div class="k-sub">de avance</div>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-icon {{ $porcentajeMeta >= 100 ? 'green' : ($porcentajeMeta >= 50 ? 'amber' : 'violet') }}">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="kpi-meta">
                <div class="k-label">Avance de meta</div>
                <div class="k-value">{{ number_format($porcentajeMeta, 1) }}%</div>
                <div class="k-sub">
                    @if($porcentajeMeta >= 100)
                        ¡Meta cumplida!
                    @else
                        Falta un {{ number_format(100 - $porcentajeMeta, 1) }}%
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- ============================================ --}}
    {{-- CONTENIDO: DOS COLUMNAS --}}
    {{-- ============================================ --}}
    <div class="row g-4">

        {{-- ============================================ --}}
        {{-- COLUMNA IZQUIERDA: FORMULARIO --}}
        {{-- ============================================ --}}
        <div class="col-lg-6">
            <div class="card-section">
                <div class="section-header">
                    <h6 class="section-title">
                        <span class="icon-wrap"><i class="bi bi-search"></i></span>
                        Consultar Pago Móvil
                    </h6>
                </div>

                <div class="section-body">
                    <form id="formPagoMovil">
                        @csrf

                        <div class="form-section-divider">Destino del pago</div>
                        <div class="row g-3 mb-1">
                            <div class="col-12">
                                <label class="form-label">
                                    Pago Móvil (Sucursal / Alias) <span class="text-danger">*</span>
                                </label>
                                <select name="SucursalPagoMovilId" id="SucursalPagoMovilId" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($configuraciones as $cfg)
                                        <option value="{{ $cfg->SucursalPagoMovilId }}"
                                                data-rif="{{ $cfg->Rif }}"
                                                data-telefono="{{ $cfg->Telefono }}">
                                            {{ $cfg->sucursal_nombre }} — {{ $cfg->Alias }} ({{ $cfg->Telefono }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">RIF del Comercio</label>
                                <input type="text" id="rifDestino" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono Destino</label>
                                <input type="text" id="telefonoDestino" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="form-section-divider">Datos del pagador</div>
                        <div class="row g-3 mb-1">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Banco Origen <span class="text-danger">*</span>
                                </label>
                                <select name="bancoOrigen" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    <option value="0102">0102 - Banco de Venezuela</option>
                                    <option value="0104">0104 - Venezolano de Crédito</option>
                                    <option value="0105">0105 - Mercantil</option>
                                    <option value="0108">0108 - Provincial</option>
                                    <option value="0114">0114 - Bancaribe</option>
                                    <option value="0115">0115 - Banco Exterior</option>
                                    <option value="0128">0128 - Banco Caroní</option>
                                    <option value="0134">0134 - Banesco</option>
                                    <option value="0137">0137 - Sofitasa</option>
                                    <option value="0138">0138 - Banco Plaza</option>
                                    <option value="0146">0146 - Bangente</option>
                                    <option value="0151">0151 - BFC Banco Fondo Común</option>
                                    <option value="0156">0156 - 100% Banco</option>
                                    <option value="0157">0157 - DelSur</option>
                                    <option value="0163">0163 - Banco del Tesoro</option>
                                    <option value="0166">0166 - Banco Agrícola de Venezuela</option>
                                    <option value="0168">0168 - Bancrecer</option>
                                    <option value="0169">0169 - Mi Banco</option>
                                    <option value="0171">0171 - Banco Activo</option>
                                    <option value="0172">0172 - Bancamiga</option>
                                    <option value="0174">0174 - Banplus</option>
                                    <option value="0175">0175 - Banco Bicentenario</option>
                                    <option value="0177">0177 - Banfanb</option>
                                    <option value="0191">0191 - BNC</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Teléfono del Pagador <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="text" name="telefonoPagador" id="telefonoPagador" class="form-control"
                                           placeholder="Ej: 04127141363" required>
                                    <button class="btn btn-soft" type="button" id="btnBuscarPagos" disabled
                                            title="Buscar todos los pagos de este cliente">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Cédula del Pagador <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <select id="tipoCedula" class="form-select" style="max-width:80px;">
                                        <option value="V">V</option>
                                        <option value="E">E</option>
                                        <option value="P">P</option>
                                    </select>
                                    <input type="text" id="numeroCedula" class="form-control"
                                           placeholder="Ej: 27037606" inputmode="numeric" pattern="[0-9]+" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Referencia <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="referencia" class="form-control"
                                       placeholder="Ej: 123112313" required>
                            </div>
                        </div>

                        <div class="form-section-divider">Detalle de la transacción</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Fecha del Pago <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="fechaPago" class="form-control"
                                       value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Monto (Bs.) <span class="text-danger">*</span>
                                </label>
                                <input type="text" inputmode="numeric" name="importe" id="importe" class="form-control"
                                       placeholder="0.00" value="0.00" required>
                            </div>
                        </div>

                        <hr class="my-4" style="border-color:#e2e8f0;">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-soft">
                                <i class="bi bi-x-lg me-1"></i> Limpiar
                            </button>
                            <button type="submit" class="btn btn-primary-ts" id="btnConsultar">
                                <i class="bi bi-search me-1"></i> Consultar
                            </button>
                        </div>
                    </form>

                    {{-- Resultado de la consulta --}}
                    <div id="resultado" class="mt-4" style="display:none;">
                        <div id="resultadoCard"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- COLUMNA DERECHA: LISTADO DE PAGOS DEL DÍA --}}
        {{-- ============================================ --}}
        <div class="col-lg-6">
            <div class="card-section">
                <div class="section-header">
                    <h6 class="section-title">
                        <span class="icon-wrap"><i class="bi bi-list-check"></i></span>
                        Pagos Verificados Hoy
                    </h6>

                    @if(isset($pagosHoy) && $pagosHoy->count() > 0)
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="stat-badge">
                            <i class="bi bi-receipt"></i> {{ $totalPagosHoy }}
                        </span>
                        <span class="stat-badge success">
                            <i class="bi bi-cash-coin"></i> Bs. {{ number_format($totalMontoHoy, 2, ',', '.') }}
                        </span>
                    </div>
                    @endif
                </div>

                <div class="section-body p-0">
                    @if(isset($pagosHoy) && $pagosHoy->count() > 0)
                    <div class="table-scroll">
                        <table class="table table-pagos align-middle mb-0">
                            <thead style="position:sticky;top:0;z-index:1;">
                                <tr>
                                    <th>REFERENCIA</th>
                                    <th>PAGADOR</th>
                                    <th>BANCO</th>
                                    <th class="text-end">MONTO</th>
                                    <th>HORA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pagosHoy as $p)
                                <tr>
                                    <td><code>{{ $p->Referencia }}</code></td>
                                    <td>
                                        <div class="fw-semibold">{{ $p->CedulaPagador }}</div>
                                        <small class="text-muted">{{ $p->TelefonoPagador }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $p->BancoOrigen }}</div>
                                        <small class="text-muted">{{ $p->BancoOrigenNombre }}</small>
                                    </td>
                                    <td class="text-end fw-bold" style="color:var(--ts-success);">
                                        Bs. {{ number_format($p->Importe, 2, ',', '.') }}
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $p->FechaVerificacionFormateada }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p class="mb-0">Aún no hay pagos verificados hoy</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ============================================ --}}
{{-- MODAL: PAGOS DEL CLIENTE --}}
{{-- ============================================ --}}
<div class="modal fade" id="modalPagosCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header ts-modal-header">
                <h5 class="modal-title"><i class="bi bi-list-check me-2"></i>Pagos Recibidos del Cliente</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalPagosContent" class="p-4">
                    <!-- Aquí se inyectará la tabla -->
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- MODAL: META DEL MES ACTUAL --}}
{{-- ============================================ --}}
@if($metaActual > 0)
@php
    $porc = min($porcentajeMeta, 100);
    $porcentajeFaltante = max(100 - $porcentajeMeta, 0);
    $colorBarra = $porcentajeMeta >= 100 ? 'bg-success' : ($porcentajeMeta >= 50 ? 'bg-warning' : 'bg-danger');
    $colorTexto = $porcentajeMeta >= 100 ? 'text-success' : ($porcentajeMeta >= 50 ? 'text-warning' : 'text-danger');
    $mensaje = $porcentajeMeta >= 100
        ? '¡Meta cumplida! Excelente trabajo.'
        : ($porcentajeMeta >= 50
            ? '¡Vas por buen camino! Sigue así.'
            : 'Aún puedes lograrlo, ¡vamos con todo!');
    $icono = $porcentajeMeta >= 100 ? 'bi-trophy-fill' : ($porcentajeMeta >= 50 ? 'bi-graph-up-arrow' : 'bi-lightning-charge-fill');
    $meses = [1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'];
@endphp

<div class="modal fade" id="modalMetaMes" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header ts-modal-header">
                <div>
                    <h5 class="modal-title mb-0">
                        <i class="bi bi-bullseye me-2"></i>Meta del Mes
                    </h5>
                    <small style="opacity:.85;">
                        {{ $meses[$mesActual] }} {{ $anioActual }}
                        @if(isset($configuraciones[0]))
                            — {{ $configuraciones[0]->sucursal_nombre }}
                        @endif
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">

                <div class="mb-4 text-center">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-muted small">Avance de la meta</span>
                        <span class="fw-bold {{ $colorTexto }}" style="font-size:1.6rem;">
                            {{ number_format($porcentajeMeta, 1) }}%
                        </span>
                    </div>
                    <div class="progress" style="height:26px;border-radius:13px;background:#e2e8f0;">
                        <div class="progress-bar {{ $colorBarra }}"
                             role="progressbar"
                             style="width: {{ $porc }}%;border-radius:13px;font-weight:600;"
                             aria-valuenow="{{ $porc }}" aria-valuemin="0" aria-valuemax="100">
                            @if($porc >= 15)
                                {{ number_format($porcentajeMeta, 1) }}%
                            @endif
                        </div>
                    </div>
                </div>

                <div class="alert border-0 mb-0 d-flex align-items-center gap-3"
                     style="background:linear-gradient(135deg,#f5f3ff,#ede9fe);border-radius:12px;">
                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                         style="width:48px;height:48px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);">
                        <i class="bi {{ $icono }} text-white" style="font-size:1.3rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">{{ $mensaje }}</div>
                        <small class="text-muted">
                            @if($porcentajeMeta < 100)
                                Te falta un <strong>{{ number_format($porcentajeFaltante, 1) }}%</strong> de ventas para cerrar el mes con la meta cumplida.
                            @else
                                Superaste la meta. ¡Felicidades!
                            @endif
                        </small>
                    </div>
                </div>

            </div>

            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-primary-ts px-4" data-bs-dismiss="modal">
                    <i class="bi bi-check2-circle me-1"></i>Entendido
                </button>
            </div>

        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ============================================
// FORMATEO TIPO CAJA REGISTRADORA
// ============================================
const inputImporte = document.getElementById('importe');
let centavos = 0;

// ============================================
// LÓGICA PARA BUSCAR PAGOS DEL CLIENTE
// ============================================
const selectSucursal = document.getElementById('SucursalPagoMovilId');
const selectBanco = document.querySelector('select[name="bancoOrigen"]');
const inputTelefono = document.getElementById('telefonoPagador');
const btnBuscarPagos = document.getElementById('btnBuscarPagos');

function validarBotonBuscar() {
    const sucursalOk = selectSucursal.value !== '';
    const bancoOk = selectBanco.value !== '';
    const telefonoOk = inputTelefono.value.trim().length >= 10;
    btnBuscarPagos.disabled = !(sucursalOk && bancoOk && telefonoOk);
}

selectSucursal.addEventListener('change', validarBotonBuscar);
selectBanco.addEventListener('change', validarBotonBuscar);
inputTelefono.addEventListener('input', validarBotonBuscar);

btnBuscarPagos.addEventListener('click', async function() {
    const bancoOrigen = selectBanco.value;
    const telefonoCliente = inputTelefono.value.trim();
    const sucursalId = selectSucursal.value;
    const fechaPago = new Date().toISOString().slice(0, 10);

    const btnOriginal = btnBuscarPagos.innerHTML;
    btnBuscarPagos.disabled = true;
    btnBuscarPagos.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    try {
        const res = await fetch('{{ route("pago.movil.buscar.pagos") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                SucursalPagoMovilId: sucursalId,
                bancoOrigen: bancoOrigen,
                telefonoCliente: telefonoCliente,
                fechaPago: fechaPago
            })
        });

        const rawText = await res.text();

        if (res.status === 419) {
            Swal.fire('Error CSRF', 'El token de seguridad expiró. Recarga la página.', 'error');
            return;
        }
        if (res.status === 404) {
            Swal.fire('Error 404', 'La ruta no existe. Revisa routes/web.php.', 'error');
            return;
        }
        if (res.status === 500) {
            Swal.fire('Error 500', 'Error en el servidor. Revisa storage/logs/laravel.log.', 'error');
            return;
        }

        const data = JSON.parse(rawText);
        mostrarPagosEnModal(data);

    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: err.message || 'Revisa la consola (F12).',
            confirmButtonColor: '#dc2626'
        });
    } finally {
        btnBuscarPagos.disabled = false;
        btnBuscarPagos.innerHTML = btnOriginal;
        validarBotonBuscar();
    }
});

function mostrarPagosEnModal(data) {
    const modalEl = document.getElementById('modalPagosCliente');
    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    const content = document.getElementById('modalPagosContent');

    if (!data.success || !data.resultados || data.resultados.length === 0) {
        content.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                <h5>No se encontraron pagos</h5>
                <p class="mb-0">${data.mensaje_amigable || 'No hay registros para este cliente.'}</p>
            </div>
        `;
        modal.show();
        return;
    }

    const pagosOrdenados = [...data.resultados].sort((a, b) => {
        const fechaA = new Date(a.fechaPago + 'T00:00:00');
        const fechaB = new Date(b.fechaPago + 'T00:00:00');
        return fechaB - fechaA;
    });

    let filas = '';
    pagosOrdenados.forEach((pago) => {
        const pagoJson = JSON.stringify(pago).replace(/"/g, '&quot;');
        const conciliado = pago.conciliado === 'SI';
        const badgeClass = conciliado ? 'bg-success' : 'bg-warning text-dark';

        filas += `
            <tr>
                <td><code>${pago.referencia}</code></td>
                <td>${formatearFecha(pago.fechaPago)}</td>
                <td class="text-end fw-bold">Bs. ${parseFloat(pago.monto).toFixed(2)}</td>
                <td class="text-center">
                    <span class="badge ${badgeClass}">${pago.conciliado}</span>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-primary" onclick="seleccionarPago(${pagoJson})" title="Llenar formulario">
                        <i class="bi bi-arrow-down-circle"></i> Seleccionar
                    </button>
                </td>
            </tr>
        `;
    });

    content.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-bold">Pagos Recibidos</h6>
            <span class="badge bg-primary rounded-pill">${data.total} pago${data.total !== 1 ? 's' : ''}</span>
        </div>
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table class="table table-sm table-hover align-middle">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                    <tr>
                        <th>Referencia</th>
                        <th>Fecha</th>
                        <th class="text-end">Monto</th>
                        <th class="text-center">Conciliado</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    ${filas}
                </tbody>
            </table>
        </div>
    `;

    modal.show();
}

function formatearFecha(fechaStr) {
    if (!fechaStr) return '—';
    const partes = fechaStr.split('-');
    if (partes.length === 3) {
        return `${partes[2]}/${partes[1]}/${partes[0]}`;
    }
    return fechaStr;
}

function seleccionarPago(pago) {
    const inputReferencia = document.querySelector('input[name="referencia"]');
    if (inputReferencia) {
        inputReferencia.value = pago.referencia;
    }

    const inputFecha = document.querySelector('input[name="fechaPago"]');
    if (inputFecha) {
        inputFecha.value = pago.fechaPago;
    }

    const inputMonto = document.getElementById('importe');
    if (inputMonto) {
        const montoNumerico = parseFloat(pago.monto);
        centavos = Math.round(montoNumerico * 100);
        inputMonto.value = formatearMonto(centavos);
    }

    const modalEl = document.getElementById('modalPagosCliente');
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) {
        modal.hide();
    }

    const inputCedula = document.getElementById('numeroCedula');
    if (inputCedula) {
        inputCedula.focus();
    }
}

inputImporte.addEventListener('input', function(e) {
    const soloDigitos = this.value.replace(/\D/g, '');
    centavos = soloDigitos ? parseInt(soloDigitos, 10) : 0;
    if (centavos > 99999999999) {
        centavos = 99999999999;
    }
    this.value = formatearMonto(centavos);
});

inputImporte.addEventListener('focus', function() {
    this.select();
});

inputImporte.addEventListener('blur', function() {
    if (!this.value || this.value === '0.00' || this.value === '0,00') {
        centavos = 0;
        this.value = '0.00';
    }
});

function formatearMonto(centavos) {
    const entero  = Math.floor(centavos / 100);
    const decimal = (centavos % 100).toString().padStart(2, '0');
    return entero + '.' + decimal;
}

document.getElementById('SucursalPagoMovilId').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    document.getElementById('rifDestino').value = opt.dataset.rif || '';
    document.getElementById('telefonoDestino').value = opt.dataset.telefono || '';
});

document.getElementById('formPagoMovil').addEventListener('submit', async function(e) {
    e.preventDefault();

    const tipo   = document.getElementById('tipoCedula').value;
    const numero = document.getElementById('numeroCedula').value.trim();

    if (!/^\d+$/.test(numero)) {
        Swal.fire({
            icon: 'warning',
            title: 'Cédula inválida',
            text: 'El número de cédula debe contener solo dígitos.',
            confirmButtonColor: '#7c3aed'
        });
        return;
    }

    const btn = document.getElementById('btnConsultar');
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Consultando...';

    const formData = Object.fromEntries(new FormData(this).entries());
    delete formData._token;
    formData.cedulaPagador = (tipo + numero).toUpperCase();
    formData.importe = (centavos / 100).toFixed(2);

    if (parseFloat(formData.importe) < 0.01) {
        Swal.fire({
            icon: 'warning',
            title: 'Monto inválido',
            text: 'El monto debe ser mayor a 0.',
            confirmButtonColor: '#7c3aed'
        });
        btn.disabled = false;
        btn.innerHTML = originalHTML;
        return;
    }

    try {
        const res = await fetch('{{ route('pago.movil.publico.consultar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        });

        const data = await res.json();
        mostrarResultado(data);

        if (data.success === true) {
            setTimeout(() => {
                window.location.reload();
            }, 2500);
        }
    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: err.message,
            confirmButtonColor: '#dc2626'
        });
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    }
});

function mostrarResultado(data) {
    const wrapper = document.getElementById('resultado');
    const card = document.getElementById('resultadoCard');
    wrapper.style.display = 'block';

    const exitoso = data.success === true;
    const bg = exitoso
        ? 'linear-gradient(135deg,#10b981 0%,#059669 100%)'
        : 'linear-gradient(135deg,#ef4444 0%,#dc2626 100%)';
    const icono = exitoso ? 'check-circle-fill' : 'x-circle-fill';

    const amount = data.data?.amount ?? '—';
    const reason = data.mensaje_amigable ?? data.data?.reason ?? data.message ?? 'Sin información';
    const status = data.data?.status ?? data.code ?? '—';

    card.innerHTML = `
        <div class="card border-0" style="border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.08);">
            <div class="card-header text-white" style="background:${bg};padding:14px 18px;border:none;">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-${icono}"></i>
                    ${exitoso ? 'Pago Verificado' : 'Pago No Verificado'}
                </h6>
            </div>
            <div class="card-body p-3">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width:40%;font-size:0.85rem;">Estado:</td>
                        <td class="fw-bold ${exitoso ? 'text-success' : 'text-danger'}" style="font-size:0.85rem;">
                            ${exitoso ? 'Transacción realizada' : 'No conciliada'}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:0.85rem;">Monto:</td>
                        <td class="fw-bold" style="font-size:0.85rem;">Bs. ${amount}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:0.85rem;">Código:</td>
                        <td><code style="font-size:0.75rem;">${status}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:0.85rem;">Mensaje:</td>
                        <td style="font-size:0.85rem;">${reason}</td>
                    </tr>
                </table>

                <details class="mt-2">
                    <summary class="text-muted" style="cursor:pointer;font-size:0.78rem;">
                        Ver respuesta completa
                    </summary>
                    <pre class="mt-2 p-2 bg-light" style="border-radius:6px;font-size:0.68rem;overflow-x:auto;">${JSON.stringify(data, null, 2)}</pre>
                </details>
            </div>
        </div>
    `;

    if (exitoso) {
        Swal.fire({
            icon: 'success',
            title: '¡Pago Verificado!',
            html: `
                <p class="mb-2">${reason}</p>
                <p class="mb-0"><strong>Monto:</strong> Bs. ${amount}</p>
            `,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#10b981',
            timer: 6000,
            timerProgressBar: true,
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Pago No Verificado',
            html: `
                <p class="mb-2">${reason}</p>
                <p class="mb-0" style="font-size:0.85rem;color:#6b7280;">
                    <strong>Código del banco:</strong> ${status}
                </p>
            `,
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#dc2626',
        });
    }
}

@if($metaActual > 0)
document.addEventListener('DOMContentLoaded', function () {
    const modalMeta = document.getElementById('modalMetaMes');
    if (!modalMeta) return;

    // ✅ Mostrar solo si no se ha mostrado en esta sesión de navegador
    if (!sessionStorage.getItem('metaModalShown')) {
        setTimeout(() => {
            new bootstrap.Modal(modalMeta).show();
            sessionStorage.setItem('metaModalShown', '1');
        }, 400);
    }
});
@endif
</script>

</body>
</html>