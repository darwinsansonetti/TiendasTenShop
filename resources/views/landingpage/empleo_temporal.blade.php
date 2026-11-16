@extends('layout.layout_landing')

@section('title', 'Empleo Temporal - Tiendas TenShop')

@section('content')
<main class="bg_gray">
    
    {{-- Encabezado Compacto --}}
    <div class="container margin_30">
        <div class="p-4 p-md-5 rounded-4 shadow-sm text-white position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%);">
            
            {{-- Adorno de fondo --}}
            <div class="position-absolute" style="right: -20px; bottom: -20px; opacity: 0.1;">
                <i class="bi bi-person-badge" style="font-size: 10rem;"></i>
            </div>

            <div class="row align-items-center position-relative z-1">
                <div class="col-lg-8">
                    <span class="badge bg-white text-purple mb-2 fw-bold" style="color: #7c3aed;">
                        <i class="bi bi-briefcase-fill me-1"></i> Oportunidad Laboral
                    </span>
                    <h1 class="fw-bold mb-2 text-white" style="font-size: 2rem;">Trabaja con Nosotros</h1>
                    <p class="lead mb-0 text-white-50" style="font-size: 1rem;">
                        Completa tus datos a continuación. Forma parte de nuestro equipo de empleo temporal y crece con Tiendas TenShop.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!--/Encabezado-->
    
    <div class="bg_white">
        <div class="container margin_60_35">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    {{-- Alertas de sesión --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Tarjeta del Formulario --}}
                    <div class="card border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                        
                        {{-- Header del Formulario --}}
                        <div class="card-header border-0 py-4" 
                            style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark" style="font-size: 1.1rem;">
                                <i class="bi bi-file-earmark-person me-2 text-purple" style="color: #7c3aed;"></i>
                                Formulario de Solicitud
                            </h5>
                        </div>

                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('landingpage.temporal.store') }}" method="POST">
                                @csrf
                                
                                {{-- Sección: Datos Personales --}}
                                <div class="mb-5">
                                    <h6 class="fw-bold mb-3" style="color: #7c3aed; font-size: 0.95rem;">
                                        <i class="bi bi-person me-1"></i> Datos Personales
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Nombres *</label>
                                            <input type="text" name="nombres" class="form-control form-control-lg" 
                                                style="font-size: 0.9rem; border-radius: 8px;" 
                                                value="{{ old('nombres') }}" required placeholder="Tus nombres">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Apellidos *</label>
                                            <input type="text" name="apellidos" class="form-control form-control-lg" 
                                                style="font-size: 0.9rem; border-radius: 8px;" 
                                                value="{{ old('apellidos') }}" required placeholder="Tus apellidos">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Cédula de Identidad *</label>
                                            {{-- ❌ Quitamos input-group-lg del div --}}
                                            <div class="input-group" style="border-radius: 8px;">
                                                <select name="tipo_cedula" class="form-select form-select-lg" 
                                                        style="max-width: 80px; font-size: 0.9rem;" required>
                                                    <option value="V" {{ old('tipo_cedula') == 'V' ? 'selected' : '' }}>V</option>
                                                    <option value="E" {{ old('tipo_cedula') == 'E' ? 'selected' : '' }}>E</option>
                                                </select>
                                                <input type="text" name="cedula" class="form-control form-control-lg" 
                                                    style="font-size: 0.9rem;"
                                                    value="{{ old('cedula') }}" required 
                                                    placeholder="Ej: 12345678" 
                                                    inputmode="numeric" 
                                                    pattern="[0-9]{6,10}" 
                                                    maxlength="10"
                                                    title="Ingrese entre 6 y 10 dígitos numéricos">
                                            </div>
                                            <small class="text-muted" style="font-size: 0.75rem;">Solo números, sin puntos ni guiones.</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Fecha de Nacimiento *</label>
                                            <input type="date" name="fecha_nacimiento" class="form-control form-control-lg" 
                                                style="font-size: 0.9rem; border-radius: 8px;" 
                                                value="{{ old('fecha_nacimiento') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Teléfono de Contacto *</label>
                                            <input type="text" name="telefono_contacto" class="form-control form-control-lg" 
                                                style="font-size: 0.9rem; border-radius: 8px;" 
                                                value="{{ old('telefono_contacto') }}" required 
                                                placeholder="Ej: 0414-1234567"
                                                pattern="[0-9\-]+"
                                                title="Ingrese un número de teléfono válido">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Dirección *</label>
                                            <input type="text" name="direccion" class="form-control form-control-lg" 
                                                style="font-size: 0.9rem; border-radius: 8px;" 
                                                value="{{ old('direccion') }}" required placeholder="Tu dirección completa">
                                        </div>
                                    </div>
                                </div>

                                {{-- Sección: Datos Bancarios --}}
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3" style="color: #7c3aed; font-size: 0.95rem;">
                                        <i class="bi bi-bank me-1"></i> Datos Bancarios
                                    </h6>
                                    
                                    <div class="alert alert-light border d-flex align-items-center mb-3" role="alert" 
                                        style="border-radius: 8px; border-left: 4px solid #7c3aed !important;">
                                        <i class="bi bi-info-circle-fill me-2" style="color: #7c3aed;"></i>
                                        <small class="mb-0 text-muted">
                                            La cuenta bancaria debe ser <strong>propia del titular o trabajador</strong> solicitante.
                                        </small>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Banco *</label>
                                            <select name="banco" class="form-select form-select-lg" style="font-size: 0.9rem; border-radius: 8px;" required>
                                                <option value="">Seleccione su banco...</option>
                                                <option value="0102 - Banco de Venezuela" {{ old('banco') == '0102 - Banco de Venezuela' ? 'selected' : '' }}>0102 - Banco de Venezuela</option>
                                                <option value="0104 - Venezolano de Crédito" {{ old('banco') == '0104 - Venezolano de Crédito' ? 'selected' : '' }}>0104 - Venezolano de Crédito</option>
                                                <option value="0105 - Mercantil" {{ old('banco') == '0105 - Mercantil' ? 'selected' : '' }}>0105 - Mercantil</option>
                                                <option value="0108 - Provincial" {{ old('banco') == '0108 - Provincial' ? 'selected' : '' }}>0108 - Provincial</option>
                                                <option value="0114 - Bancaribe" {{ old('banco') == '0114 - Bancaribe' ? 'selected' : '' }}>0114 - Bancaribe</option>
                                                <option value="0115 - Banco Exterior" {{ old('banco') == '0115 - Banco Exterior' ? 'selected' : '' }}>0115 - Banco Exterior</option>
                                                <option value="0128 - Banco Caroní" {{ old('banco') == '0128 - Banco Caroní' ? 'selected' : '' }}>0128 - Banco Caroní</option>
                                                <option value="0134 - Banesco" {{ old('banco') == '0134 - Banesco' ? 'selected' : '' }}>0134 - Banesco</option>
                                                <option value="0137 - Sofitasa" {{ old('banco') == '0137 - Sofitasa' ? 'selected' : '' }}>0137 - Sofitasa</option>
                                                <option value="0138 - Banco Plaza" {{ old('banco') == '0138 - Banco Plaza' ? 'selected' : '' }}>0138 - Banco Plaza</option>
                                                <option value="0146 - Bangente" {{ old('banco') == '0146 - Bangente' ? 'selected' : '' }}>0146 - Bangente</option>
                                                <option value="0151 - BFC Banco Fondo Común" {{ old('banco') == '0151 - BFC Banco Fondo Común' ? 'selected' : '' }}>0151 - BFC Banco Fondo Común</option>
                                                <option value="0156 - 100% Banco" {{ old('banco') == '0156 - 100% Banco' ? 'selected' : '' }}>0156 - 100% Banco</option>
                                                <option value="0157 - DelSur" {{ old('banco') == '0157 - DelSur' ? 'selected' : '' }}>0157 - DelSur</option>
                                                <option value="0163 - Banco del Tesoro" {{ old('banco') == '0163 - Banco del Tesoro' ? 'selected' : '' }}>0163 - Banco del Tesoro</option>
                                                <option value="0166 - Banco Agrícola de Venezuela" {{ old('banco') == '0166 - Banco Agrícola de Venezuela' ? 'selected' : '' }}>0166 - Banco Agrícola de Venezuela</option>
                                                <option value="0168 - Bancrecer" {{ old('banco') == '0168 - Bancrecer' ? 'selected' : '' }}>0168 - Bancrecer</option>
                                                <option value="0169 - Mi Banco" {{ old('banco') == '0169 - Mi Banco' ? 'selected' : '' }}>0169 - Mi Banco</option>
                                                <option value="0171 - Banco Activo" {{ old('banco') == '0171 - Banco Activo' ? 'selected' : '' }}>0171 - Banco Activo</option>
                                                <option value="0172 - Bancamiga" {{ old('banco') == '0172 - Bancamiga' ? 'selected' : '' }}>0172 - Bancamiga</option>
                                                <option value="0174 - Banplus" {{ old('banco') == '0174 - Banplus' ? 'selected' : '' }}>0174 - Banplus</option>
                                                <option value="0175 - Banco Bicentenario" {{ old('banco') == '0175 - Banco Bicentenario' ? 'selected' : '' }}>0175 - Banco Bicentenario</option>
                                                <option value="0177 - Banfanb" {{ old('banco') == '0177 - Banfanb' ? 'selected' : '' }}>0177 - Banfanb</option>
                                                <option value="0191 - BNC" {{ old('banco') == '0191 - BNC' ? 'selected' : '' }}>0191 - BNC</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Número de Cuenta *</label>
                                            <input type="text" name="numero_cuenta" class="form-control form-control-lg" 
                                                style="font-size: 0.9rem; border-radius: 8px;" 
                                                value="{{ old('numero_cuenta') }}" required 
                                                placeholder="Ej: 01020123456789012345"
                                                inputmode="numeric" 
                                                pattern="[0-9]{20}" 
                                                maxlength="20" 
                                                minlength="20"
                                                title="El número de cuenta debe tener exactamente 20 dígitos">
                                            <small class="text-muted" style="font-size: 0.75rem;">Debe contener exactamente 20 dígitos numéricos.</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold text-muted" style="font-size: 0.82rem;">Tipo de Cuenta *</label>
                                            <select name="tipo_cuenta" class="form-select form-select-lg" style="font-size: 0.9rem; border-radius: 8px;" required>
                                                <option value="">Seleccione...</option>
                                                <option value="Ahorro" {{ old('tipo_cuenta') == 'Ahorro' ? 'selected' : '' }}>Ahorro</option>
                                                <option value="Corriente" {{ old('tipo_cuenta') == 'Corriente' ? 'selected' : '' }}>Corriente</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- Botón de Enviar --}}
                                <div class="text-center mt-5 pt-3 border-top">
                                    <button type="submit" class="btn_1" 
                                            style="padding: 14px 50px; font-size: 1rem; border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);">
                                        <i class="bi bi-send-fill me-2"></i> Enviar Solicitud
                                    </button>
                                    <p class="text-muted mt-3" style="font-size: 0.75rem;">
                                        Al enviar, aceptas que revisemos tus datos para futuras oportunidades laborales.
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection