@extends('layouts.app')

@section('title', 'Actualizar a Perfil Comercial - ' . config('app.name'))

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
    // Pasar la API Key directamente al JavaScript
    window.GOOGLE_MAPS_API_KEY = '{{ $googleMapsApiKey ?? "" }}';
</script>
@vite(['resources/js/map/comercial-map.js'])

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
                        <h3>Publicidad</h3>
                        <p>Tu negocio aparecerá en seccion "asociados" de la plataforma.</p>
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

    {{-- Incluir Componente del Formulario --}}
    @include('perfil-comercial.components.form-comercial')

</div>

@endsection

