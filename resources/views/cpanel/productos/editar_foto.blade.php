@extends('layout.layout_dashboard')

@section('title', 'Editar Foto del Producto')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h4 class="mb-0 fw-bold text-dark" style="font-size:1.1rem;">Editar Foto del Producto</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('cpanel.listado.productos.sucursal') }}">Productos</a></li>
                    <li class="breadcrumb-item active">Editar Foto</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm">
                    <div class="card-header border-0 py-3 text-white" style="background:linear-gradient(135deg,#3b82f6 0%,#1d4ed8 100%);">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-image me-2"></i>{{ $producto->Descripcion ?? 'Producto' }}</h6>
                        <small class="text-white-50">Código: {{ $producto->Codigo }}</small>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="text-center mb-4">
                            <img src="{{ $urlImagen }}" 
                                 alt="Foto Actual" 
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 250px; object-fit: contain;">
                        </div>

                        <form action="{{ route('cpanel.productos.actualizar.foto', $producto->ID) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="imagen" class="form-label fw-semibold">Nueva Imagen *</label>
                                {{-- ✅ Quitamos form-control-lg y aplicamos un estilo más limpio --}}
                                <input type="file" name="imagen" id="imagen" 
                                       class="form-control" 
                                       accept="image/*" required
                                       style="padding: 10px; border-radius: 8px; border: 1px dashed #cbd5e1; background: #f8fafc; cursor: pointer;">
                                <small class="text-muted">Formatos permitidos: JPG, PNG. Máx 2MB.</small>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('cpanel.listado.productos.sucursal') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Volver
                                </a>
                                <button type="submit" class="btn btn-primary" style="background:#1d4ed8;border:none;">
                                    <i class="bi bi-save me-1"></i>Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection