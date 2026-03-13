@extends('layouts.app')

@section('title', 'Actualizar a Perfil Comercial - ' . config('app.name'))

@section('content')
<div class="solicitud-comercial-container">
    
    {{-- Hero Section: Información del Perfil Comercial --}}
    <div class="perfil-comercial-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="bi bi-shop-window"></i>
                        <span>Impulsa tu Negocio</span>
                    </div>
                    <h1 class="hero-title">Actualiza a Perfil Comercial</h1>
                    <p class="hero-subtitle">Dale visibilidad a tu negocio relacionado con mascotas. Publica tus productos y servicios, conecta directamente con clientes y haz crecer tu emprendimiento.</p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <i class="bi bi-graph-up-arrow"></i>
                            <div>
                                <strong>+250%</strong>
                                <span>más visibilidad</span>
                            </div>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-people"></i>
                            <div>
                                <strong>Miles</strong>
                                <span>de usuarios activos</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Beneficios Section --}}
    <div class="perfil-comercial-beneficios">
        <div class="container">
            <h2 class="section-title text-center">¿Qué obtienes con tu Perfil Comercial?</h2>
            <p class="section-subtitle text-center">Herramientas profesionales para hacer crecer tu negocio</p>
            
            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-megaphone"></i>
                        </div>
                        <h3>Publicidad Destacada</h3>
                        <p>Tu negocio aparecerá en búsquedas y listados destacados de la plataforma.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <h3>Productos Ilimitados</h3>
                        <p>Publica todos los productos que ofreces sin límite de cantidad.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <h3>Servicios Profesionales</h3>
                        <p>Promociona tus servicios con descripción completa, precios y horarios.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h3>Contacto Directo</h3>
                        <p>Los clientes te contactan directamente vía teléfono, WhatsApp o correo.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <h3>Dashboard Exclusivo</h3>
                        <p>Panel de control para gestionar tu negocio, productos y estadísticas.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-images"></i>
                        </div>
                        <h3>Galería de Imágenes</h3>
                        <p>Logo, banner y múltiples fotos de tus productos y servicios.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <h3>Verificación Premium</h3>
                        <p>Sello de negocio verificado que genera confianza en tus clientes.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="beneficio-card">
                        <div class="beneficio-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <h3>Disponibilidad 24/7</h3>
                        <p>Tu negocio visible las 24 horas, los 7 días de la semana.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Aclaración Importante --}}
    <div class="perfil-comercial-info">
        <div class="container">
            <div class="info-box">
                <div class="info-icon">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div class="info-content">
                    <h3>¿Cómo funciona?</h3>
                    <p><strong>PatitasPerdidas es tu vitrina digital</strong>, no un marketplace de compra-venta. Tu perfil comercial funciona como <strong>publicidad para tu negocio</strong>: publicas tus productos y servicios con descripción, precios y fotos, y los usuarios interesados <strong>te contactan directamente</strong> a través de tu teléfono, WhatsApp o correo electrónico para concretar la compra o contratación.</p>
                    <ul class="info-list">
                        <li><i class="bi bi-check-circle-fill"></i> No procesamos pagos ni transacciones</li>
                        <li><i class="bi bi-check-circle-fill"></i> Los clientes te contactan directamente</li>
                        <li><i class="bi bi-check-circle-fill"></i> Tú decides cómo cerrar tus ventas</li>
                        <li><i class="bi bi-check-circle-fill"></i> Sin comisiones por venta</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Pricing --}}
    <div class="perfil-comercial-pricing">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="pricing-card">
                        <div class="pricing-badge">Plan Comercial</div>
                        <div class="pricing-amount">
                            <span class="currency">$</span>
                            <span class="price">45</span>
                            <span class="period">MXN/mes</span>
                        </div>
                        <p class="pricing-description">Suscripción mensual con renovación automática. Cancela cuando quieras.</p>
                        <ul class="pricing-features">
                            <li><i class="bi bi-check-lg"></i> Perfil comercial verificado</li>
                            <li><i class="bi bi-check-lg"></i> Productos y servicios ilimitados</li>
                            <li><i class="bi bi-check-lg"></i> Dashboard de administración</li>
                            <li><i class="bi bi-check-lg"></i> Estadísticas de visualizaciones</li>
                            <li><i class="bi bi-check-lg"></i> Contacto directo con clientes</li>
                            <li><i class="bi bi-check-lg"></i> Soporte prioritario</li>
                        </ul>
                        <a href="#formulario" class="btn-pricing">
                            <span>Comenzar ahora</span>
                            <i class="bi bi-arrow-down"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulario Section --}}
    <div id="formulario" class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                {{-- Cabecera del Formulario --}}
                <div class="solicitud-header">
                    <div class="solicitud-header__icon">
                        <i class="bi bi-shop"></i>
                    </div>
                    <h2 class="solicitud-header__title">Completa tu Solicitud</h2>
                    <p class="solicitud-header__subtitle">Proporciona los datos de tu negocio para activar tu perfil comercial</p>
                    
                    {{-- Pasos --}}
                    <div class="solicitud-pasos">
                        <div class="paso-item active">
                            <div class="paso-numero">1</div>
                            <span class="paso-label">Registro</span>
                        </div>
                        <div class="paso-linea"></div>
                        <div class="paso-item">
                            <div class="paso-numero">2</div>
                            <span class="paso-label">Pago</span>
                        </div>
                        <div class="paso-linea"></div>
                        <div class="paso-item">
                            <div class="paso-numero">3</div>
                            <span class="paso-label">Activación</span>
                        </div>
                    </div>
                </div>

                <div class="solicitud-card">

                    @if($errors->any())
                        <div class="solicitud-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>Por favor corrige los siguientes errores:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('comercial.guardar') }}" method="POST" enctype="multipart/form-data" class="solicitud-form">
                        @csrf

                        {{-- Sección: Información Básica --}}
                        <div class="solicitud-seccion">
                            <h3 class="solicitud-seccion__title">
                                <i class="bi bi-info-circle"></i>
                                Información Básica
                            </h3>

                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label for="nombre_negocio" class="form-label">
                                    Nombre del negocio <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('nombre_negocio') is-invalid @enderror"
                                       id="nombre_negocio" name="nombre_negocio"
                                       value="{{ old('nombre_negocio') }}"
                                       required placeholder="Ej: Veterinaria Patitas Felices">
                                @error('nombre_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="tipo_negocio" class="form-label">
                                    Tipo de negocio <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('tipo_negocio') is-invalid @enderror"
                                        id="tipo_negocio" name="tipo_negocio" required>
                                    <option value="">Selecciona...</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->value }}"
                                                @selected(old('tipo_negocio') === $tipo->value)>
                                            {{ $tipo->icono() }} {{ $tipo->etiqueta() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tipo_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Eslogan --}}
                        <div class="mb-3">
                            <label for="eslogan" class="form-label">Eslogan</label>
                            <input type="text"
                                   class="form-control @error('eslogan') is-invalid @enderror"
                                   id="eslogan" name="eslogan"
                                   value="{{ old('eslogan') }}"
                                   placeholder="Ej: Tu amigo peludo en buenas manos">
                            @error('eslogan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción del negocio</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                      id="descripcion" name="descripcion"
                                      rows="3"
                                      placeholder="Cuéntanos qué ofreces, tu experiencia, especialidades...">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        </div>
                        {{-- Fin Sección: Información Básica --}}

                        {{-- Sección: Contacto --}}
                        <div class="solicitud-seccion">
                            <h3 class="solicitud-seccion__title">
                                <i class="bi bi-telephone"></i>
                                Información de Contacto
                            </h3>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono_negocio" class="form-label">
                                    Teléfono del negocio <span class="text-danger">*</span>
                                </label>
                                <input type="tel"
                                       class="form-control @error('telefono_negocio') is-invalid @enderror"
                                       id="telefono_negocio" name="telefono_negocio"
                                       value="{{ old('telefono_negocio', $usuario->telefono ?? '') }}"
                                       required placeholder="+52 81 1234 5678">
                                @error('telefono_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input type="tel"
                                       class="form-control @error('whatsapp') is-invalid @enderror"
                                       id="whatsapp" name="whatsapp"
                                       value="{{ old('whatsapp') }}"
                                       placeholder="+52 81 1234 5678">
                                @error('whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="correo_negocio" class="form-label">Correo del negocio</label>
                                <input type="email"
                                       class="form-control @error('correo_negocio') is-invalid @enderror"
                                       id="correo_negocio" name="correo_negocio"
                                       value="{{ old('correo_negocio', $usuario->correo_electronico ?? '') }}"
                                       placeholder="contacto@minegocio.com">
                                @error('correo_negocio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sitio_web" class="form-label">Sitio web</label>
                                <input type="url"
                                       class="form-control @error('sitio_web') is-invalid @enderror"
                                       id="sitio_web" name="sitio_web"
                                       value="{{ old('sitio_web') }}"
                                       placeholder="https://www.minegocio.com">
                                @error('sitio_web')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- RFC --}}
                        <div class="mb-3">
                            <label for="rfc" class="form-label">RFC <small class="text-muted">(opcional)</small></label>
                            <input type="text"
                                   class="form-control @error('rfc') is-invalid @enderror"
                                   id="rfc" name="rfc"
                                   value="{{ old('rfc') }}"
                                   maxlength="20" placeholder="XAXX010101000">
                            @error('rfc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        </div>
                        {{-- Fin Sección: Contacto --}}

                        {{-- Sección: Ubicación y Google Maps --}}
                        <div class="solicitud-seccion">
                            <h3 class="solicitud-seccion__title">
                                <i class="bi bi-geo-alt"></i>
                                Ubicación del Negocio
                            </h3>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="calle" class="form-label">Calle y número</label>
                                <input type="text"
                                       class="form-control @error('calle') is-invalid @enderror"
                                       id="calle" name="calle"
                                       value="{{ old('calle') }}"
                                       placeholder="Ej: Av. Constitución 123">
                                @error('calle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="codigo_postal" class="form-label">Código Postal</label>
                                <input type="text"
                                       class="form-control @error('codigo_postal') is-invalid @enderror"
                                       id="codigo_postal" name="codigo_postal"
                                       value="{{ old('codigo_postal') }}"
                                       maxlength="10" placeholder="64000">
                                @error('codigo_postal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="colonia" class="form-label">Colonia</label>
                                <input type="text"
                                       class="form-control @error('colonia') is-invalid @enderror"
                                       id="colonia" name="colonia"
                                       value="{{ old('colonia') }}"
                                       placeholder="Ej: Centro">
                                @error('colonia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="municipio" class="form-label">Municipio/Delegación</label>
                                <input type="text"
                                       class="form-control @error('municipio') is-invalid @enderror"
                                       id="municipio" name="municipio"
                                       value="{{ old('municipio') }}"
                                       placeholder="Ej: Monterrey">
                                @error('municipio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ciudad" class="form-label">
                                    Ciudad <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('ciudad') is-invalid @enderror"
                                       id="ciudad" name="ciudad"
                                       value="{{ old('ciudad') }}"
                                       required placeholder="Ej: Monterrey">
                                @error('ciudad')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="estado_rep" class="form-label">
                                    Estado <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('estado_rep') is-invalid @enderror"
                                       id="estado_rep" name="estado_rep"
                                       value="{{ old('estado_rep') }}"
                                       required placeholder="Ej: Nuevo León">
                                @error('estado_rep')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Referencias --}}
                        <div class="mb-3">
                            <label for="referencias" class="form-label">Referencias de ubicación <small class="text-muted">(opcional)</small></label>
                            <textarea class="form-control @error('referencias') is-invalid @enderror"
                                      id="referencias" name="referencias"
                                      rows="2"
                                      placeholder="Ej: Frente a la plaza principal, junto a farmacia Guadalajara">{{ old('referencias') }}</textarea>
                            @error('referencias')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Google Maps - Espacio para mapa interactivo --}}
                        <div class="google-maps-container mb-3">
                            <label class="form-label">
                                <i class="bi bi-map"></i>
                                Ubicación en Google Maps
                            </label>
                            <div class="map-placeholder" id="mapContainer">
                                <div class="map-placeholder-content">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <p class="mb-2">Selecciona la ubicación de tu negocio en el mapa</p>
                                    <small class="text-muted">Se activará automáticamente al completar la dirección</small>
                                </div>
                            </div>
                            <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud') }}">
                            <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud') }}">
                            <input type="hidden" id="google_place_id" name="google_place_id" value="{{ old('google_place_id') }}">
                            <input type="hidden" id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url') }}">
                        </div>

                        </div>
                        {{-- Fin Sección: Ubicación --}}

                        {{-- Sección: Imagen --}}
                        <div class="solicitud-seccion">
                            <h3 class="solicitud-seccion__title">
                                <i class="bi bi-image"></i>
                                Imagen del Negocio
                            </h3>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="logo" class="form-label">Logo <small class="text-muted">JPG/PNG máx. 2MB</small></label>
                                <input type="file"
                                       class="form-control @error('logo') is-invalid @enderror"
                                       id="logo" name="logo"
                                       accept="image/jpeg,image/jpg,image/png">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="banner" class="form-label">Banner <small class="text-muted">JPG/PNG máx. 4MB</small></label>
                                <input type="file"
                                       class="form-control @error('banner') is-invalid @enderror"
                                       id="banner" name="banner"
                                       accept="image/jpeg,image/jpg,image/png">
                                @error('banner')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        </div>
                        {{-- Fin Sección: Imagen --}}

                        {{-- Botones de acción --}}
                        <div class="solicitud-actions">
                            <a href="{{ route('inicio') }}" class="btn-solicitud btn-solicitud--secondary">
                                <i class="bi bi-arrow-left"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn-solicitud btn-solicitud--primary">
                                <span>Continuar al Pago</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
