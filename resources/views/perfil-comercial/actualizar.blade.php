<!-- {{--
    Vista de Actualización a Perfil Comercial
    Muestra información sobre los beneficios y el costo
--}}
@extends('layouts.app')

@section('title', 'Actualizar a Perfil Comercial - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <section class="auth-hero">
                    <span class="auth-hero__badge">Mejora tu cuenta</span>
                    <h1 class="auth-hero__title">Impulsa tu negocio con un Perfil Comercial</h1>
                    <p class="mb-4">Obtén acceso a herramientas profesionales para promocionar tus servicios relacionados con mascotas y llegar a miles de dueños de mascotas en tu área.</p>
                    <p class="mb-2"><strong>Hola, {{ $usuario->nombres }}</strong></p>
                </section>
            </div>

            <div class="col-lg-7">
                <div class="auth-card">
                    {{-- Header del card --}}
                    <header class="auth-card__header">
                        <p class="auth-card__eyebrow">Actualización de cuenta</p>
                        <h2 class="auth-card__title">Perfil Comercial Profesional</h2>
                        <p class="text-muted mb-0">Una inversión única para potenciar tu presencia</p>
                    </header>

                    {{-- Precio --}}
                    <div class="comercial-precio-box mb-4">
                        <div class="text-center">
                            <div class="comercial-precio__etiqueta">Pago único</div>
                            <div class="comercial-precio__cantidad">
                                <span class="comercial-precio__cantidad-simbolo">$</span>50<span class="comercial-precio__cantidad-decimal">.00</span>
                            </div>
                            <div class="comercial-precio__periodo">MXN - Sin pagos recurrentes</div>
                        </div>
                    </div>

                    {{-- Beneficios --}}
                    <div class="comercial-beneficios mb-4">
                        <h3 class="comercial-beneficios__titulo">¿Qué obtendrás con tu actualización?</h3>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Perfil de Negocio Destacado</h4>
                        <p class="comercial-beneficio__descripcion">
                            Tu perfil aparecerá en el directorio de servicios con un badge especial de "Verificado Comercial" 
                            que genera mayor confianza en los usuarios.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Estadísticas y Métricas</h4>
                        <p class="comercial-beneficio__descripcion">
                            Accede a un dashboard con métricas de visualizaciones, contactos recibidos y análisis 
                            de rendimiento de tus publicaciones.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Promoción de Servicios</h4>
                        <p class="comercial-beneficio__descripcion">
                            Publica y promociona tus servicios veterinarios, de adiestramiento, grooming, 
                            hospedaje y otros servicios relacionados con mascotas.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Sistema de Reseñas</h4>
                        <p class="comercial-beneficio__descripcion">
                            Recibe y gestiona reseñas de clientes satisfechos. Las reseñas positivas 
                            aumentan tu credibilidad y atraen más clientes.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Geolocalización Preferente</h4>
                        <p class="comercial-beneficio__descripcion">
                            Tu negocio aparecerá en las búsquedas por ubicación cuando los usuarios 
                            busquen servicios cerca de ellos.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Mensajería Directa</h4>
                        <p class="comercial-beneficio__descripcion">
                            Los usuarios podrán contactarte directamente a través de nuestro sistema 
                            de mensajería integrado sin revelar tu información personal.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Galería de Trabajos</h4>
                        <p class="comercial-beneficio__descripcion">
                            Muestra tu portafolio con fotos de antes y después, instalaciones, 
                            equipo y casos de éxito para atraer más clientes.
                        </p>
                    </div>
                </div>

                <div class="comercial-beneficio">
                    <div class="comercial-beneficio__icono">✓</div>
                    <div class="comercial-beneficio__contenido">
                        <h4 class="comercial-beneficio__titulo">Promociones Especiales</h4>
                        <p class="comercial-beneficio__descripcion">
                            Crea y publica ofertas especiales, descuentos y paquetes para atraer 
                            nuevos clientes y fidelizar a los existentes.
                        </p>
                    </div>
                </div>
                    </div>

                    {{-- Sección de acción --}}
                    <div class="comercial-accion">
                        <div class="alert alert-info small mb-3">
                            <strong>Nota importante:</strong> Esta es una actualización permanente. Una vez completado el pago, 
                            tu cuenta tendrá acceso ilimitado a todas las funciones comerciales sin necesidad de pagos recurrentes.
                        </div>

                        <form method="POST" action="{{ route('perfil-comercial.procesar') }}">
                            @csrf
                            <button type="submit" class="auth-primary-btn w-100 mb-3">
                                Proceder al pago ($50.00 MXN)
                            </button>
                        </form>

                        <div class="text-center">
                            <a href="{{ route('perfil.ver') }}" class="btn btn-outline-secondary w-100">
                                ← Volver a mi perfil
                            </a>
                        </div>

                        {{-- Alerta informativa --}}
                        <div class="alert alert-warning mt-3">
                            <strong>Próximamente disponible:</strong> 
                            El sistema de pagos está actualmente en desarrollo. Pronto podrás procesar tu actualización 
                            de forma segura mediante tarjeta de crédito/débito, PayPal u OXXO.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection -->
