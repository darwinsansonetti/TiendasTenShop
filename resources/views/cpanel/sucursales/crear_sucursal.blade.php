@extends('layout.layout_dashboard')

@section('title', 'Nueva Sucursal')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2 me-1"
                         style="width:36px;height:36px;background:linear-gradient(135deg,#10b981,#059669);">
                        <i class="bi bi-plus-circle text-white" style="font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">Nueva Sucursal</h4>
                        <p class="mb-0 text-muted" style="font-size:0.78rem;">Registrar una nueva sucursal</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.dashboard') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.listado.sucursales') }}">Sucursales</a></li>
                    <li class="breadcrumb-item active">Nueva</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 py-3"
                 style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);">
                <h6 class="mb-0 fw-bold text-white">
                    <i class="bi bi-plus-circle me-2"></i>Crear Nueva Sucursal
                </h6>
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Hay errores en el formulario:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('cpanel.sucursales.guardar') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">

                        {{-- FOTO --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Foto (opcional)</label>
                            <div class="d-flex flex-column align-items-center border rounded p-3 bg-light">
                                <div style="width:180px; height:180px; min-width:180px; max-width:180px; min-height:180px; max-height:180px; border-radius:10px; overflow:hidden; background:#f8fafc; box-shadow:0 2px 6px rgba(0,0,0,.08); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <img id="previewFoto"
                                         src="{{ asset('assets/img/adminlte/img/produc_default.jfif') }}"
                                         alt="Sucursal"
                                         style="width:100%; height:100%; max-width:100%; max-height:100%; object-fit:contain; object-position:center; display:block; margin:0; padding:0; border:0;">
                                </div>
                                <input type="file"
                                       name="foto"
                                       id="inputFoto"
                                       class="form-control form-control-sm mt-3"
                                       accept="image/*">
                                <small class="text-muted mt-1">JPG/PNG, máx 2MB</small>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nombre *</label>
                                    <input type="text"
                                           name="nombre"
                                           class="form-control @error('nombre') is-invalid @enderror"
                                           value="{{ old('nombre') }}"
                                           required maxlength="200">
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tipo *</label>
                                    <select name="tipo"
                                            class="form-select @error('tipo') is-invalid @enderror"
                                            required>
                                        <option value="0" {{ old('tipo') == 0 ? 'selected' : '' }}>
                                            Oficina Administrativa
                                        </option>
                                        <option value="1" {{ old('tipo', 1) == 1 ? 'selected' : '' }}>
                                            Tienda / Sucursal
                                        </option>
                                        <option value="2" {{ old('tipo') == 2 ? 'selected' : '' }}>
                                            Almacén
                                        </option>
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Dirección</label>
                                    <input type="text"
                                           name="direccion"
                                           class="form-control @error('direccion') is-invalid @enderror"
                                           value="{{ old('direccion') }}"
                                           maxlength="300">
                                    @error('direccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Serial Impresora</label>
                                    <input type="text"
                                           name="serial_impresora"
                                           class="form-control"
                                           value="{{ old('serial_impresora') }}"
                                           maxlength="100"
                                           placeholder="Opcional">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Número Zeta</label>
                                    <input type="number"
                                           name="numero_zeta"
                                           class="form-control"
                                           value="{{ old('numero_zeta', 0) }}"
                                           min="0" step="1">
                                </div>

                                <div class="col-12">
                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               name="es_activa"
                                               id="es_activa"
                                               value="1"
                                               class="form-check-input"
                                               {{ old('es_activa', 1) == 1 ? 'checked' : '' }}>
                                        <label for="es_activa" class="form-check-label fw-semibold">
                                            Sucursal activa
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check form-switch">
                                        <input type="checkbox"
                                               name="es_seleccionado"
                                               id="es_seleccionado"
                                               value="1"
                                               class="form-check-input"
                                               {{ old('es_seleccionado', 0) == 1 ? 'checked' : '' }}>
                                        <label for="es_seleccionado" class="form-check-label fw-semibold">
                                            Sucursal seleccionada (por defecto)
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Guardar sucursal
                        </button>
                        <a href="{{ route('cpanel.listado.sucursales') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('inputFoto')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            Swal.fire('Error', 'El archivo debe ser una imagen', 'warning');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            Swal.fire('Error', 'La imagen no puede superar los 2MB', 'warning');
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('previewFoto').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection