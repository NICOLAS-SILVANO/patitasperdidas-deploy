{{--
    Vista Welcome (Página de inicio pública)
    Landing page para usuarios no autenticados
    Invita a registrarse o iniciar sesión para acceder a funcionalidades
--}}
@extends('layouts.app')

@section('main-class', 'home-main')

@section('content')
<div class="home-shell home-shell--locked">
    <header class="home-hero">
        <div class="home-hero__background" style="background-image: url('{{ asset('images/hero-background.jpg') }}');"></div>
        <div class="home-hero__overlay"></div>
        <div class="home-hero__content">
            <p class="home-hero__eyebrow">Bienvenido A PatitasPerdidas</p>
            <h1 class="home-hero__title">PatitasPerdidas es una plataforma que une a la comunidad para lograr el rencuentro de mascotas con su familia.</h1>
            <p class="home-hero__description">
                Su enfoque se centraliza en reportes, gestión de avistamientos y coordinación de voluntarios desde un solo lugar.
                Diseñamos esta plataforma para que cada segundo cuente cuando una mascota se pierde.
            </p>
        <div class="home-hero__actions">
            @guest
                <a class="home-hero__cta" href="{{ route('reportes.index') }}">Explorar reportes</a>
                <a class="home-hero__ghost" href="{{ route('register') }}">Registrar un caso</a>
            @else
                <a class="home-hero__cta" href="{{ route('reportes.index') }}">Explorar reportes</a>
                <a class="home-hero__ghost" href="{{ route('mascotas.create') }}">Registrar un caso</a>
            @endguest
        </div>
            @guest
                <p class="home-hero__notice">Accede o crea tu cuenta para activar las acciones y módulos interactivos.</p>
            @endguest
        </div>
    </header>

    {{-- Sección de Reportes Activos --}}
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="lost-highlight__section-title">
                Mascotas Perdidas Recientemente
            </h2>
            <p class="lost-highlight__section-copy">
                Ayuda a estas familias a reencontrarse con sus mascotas. Cada avistamiento cuenta.
            </p>
        </div>

        @php($reportesDestacadosView = collect($reportesDestacados ?? [])->values())

        @if($reportesDestacadosView->isNotEmpty())
            <div class="lost-highlight-strip" aria-label="Mascotas perdidas destacadas">
                <button type="button" class="lost-highlight-strip__nav lost-highlight-strip__nav--prev" data-direction="-1" aria-label="Anterior">&lt;</button>
                <button type="button" class="lost-highlight-strip__nav lost-highlight-strip__nav--next" data-direction="1" aria-label="Siguiente">&gt;</button>

                <div id="lost-highlight-track" class="lost-highlight-strip__track lost-highlight-strip__track--count-{{ $reportesDestacadosView->count() }}" data-highlight-track>
                    @foreach($reportesDestacadosView as $index => $reporte)
                        @php($mascota = $reporte->mascota)
                        @php($galeriaFotos = $reporte->fotos->sortBy('orden')->values()->take(5))
                        @php($fotoPrincipal = $galeriaFotos->first()?->foto_url ?? $mascota?->foto_url ?? asset('images/hero-background.jpg'))
                        @php($tiempoPerdida = $reporte->fecha_extravio?->locale('es')->diffForHumans())
                        @php($especieLabel = $mascota?->especie?->etiqueta())
                        @php($razaLabel = $mascota?->raza)
                        @php($ubicacionPerdida = $reporte->ubicacion_perdida)
                        @php($circunstancias = trim((string) $reporte->circunstancias))
                        @php($descripcionRecortada = trim((string) $reporte->descripcion))

                        <article class="lost-highlight-tile lost-highlight-tile--wide">
                            <div class="lost-highlight-tile__top">
                                <div class="lost-highlight-tile__media">
                                @if($galeriaFotos->count() > 1)
                                    <div id="lost-tile-carousel-{{ $index }}" class="carousel slide lost-highlight-tile__carousel" data-bs-ride="carousel" data-bs-interval="9000" data-bs-pause="hover" data-bs-touch="true">
                                        <div class="carousel-inner">
                                            @foreach($galeriaFotos as $slideIndex => $foto)
                                                <div class="carousel-item {{ $slideIndex === 0 ? 'active' : '' }}">
                                                    <img src="{{ $foto->foto_url }}" alt="Foto de {{ $mascota?->nombre ?? 'mascota' }}" loading="lazy">
                                                </div>
                                            @endforeach
                                        </div>

                                        <button class="carousel-control-prev" type="button" data-bs-target="#lost-tile-carousel-{{ $index }}" data-bs-slide="prev" aria-label="Imagen anterior">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#lost-tile-carousel-{{ $index }}" data-bs-slide="next" aria-label="Imagen siguiente">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                @else
                                    <img class="lost-highlight-tile__image" src="{{ $galeriaFotos->first()?->foto_url ?? $fotoPrincipal }}" alt="Foto de {{ $mascota?->nombre ?? 'mascota' }}" loading="lazy">
                                @endif
                                <span class="lost-highlight-tile__badge">Perdida</span>
                                @if($reporte->recompensa && $reporte->monto_recompensa)
                                    <span class="lost-highlight-tile__badge lost-highlight-tile__badge--reward">
                                        Recompensa ${{ number_format($reporte->monto_recompensa, 0) }}
                                    </span>
                                @endif
                                </div>
                            </div>

                            <div class="lost-highlight-tile__body">
                                <div class="lost-highlight-tile__header">
                                    <h3 class="lost-highlight-tile__name">{{ $mascota?->nombre ?? 'Mascota sin nombre' }}</h3>

                                    @if($especieLabel || $razaLabel)
                                        <p class="lost-highlight-tile__meta">
                                            {{ implode(' • ', array_filter([$especieLabel, $razaLabel])) }}
                                        </p>
                                    @endif

                                    <p class="lost-highlight-tile__time">
                                        <span class="lost-highlight-tile__time-label">Perdida:</span>
                                        {{ $tiempoPerdida ?? 'Sin fecha' }}
                                    </p>
                                </div>

                                <div class="lost-highlight-tile__grid">
                                    <div class="lost-highlight-tile__field lost-highlight-tile__field--location">
                                        <span class="lost-highlight-tile__field-label">Ubicación de pérdida</span>
                                        <span class="lost-highlight-tile__field-value">{{ $ubicacionPerdida ?: 'Ubicación sin especificar' }}</span>
                                    </div>

                                    @if($circunstancias !== '')
                                        <div class="lost-highlight-tile__field lost-highlight-tile__field--circumstances">
                                            <span class="lost-highlight-tile__field-label">Circunstancias</span>
                                            <span class="lost-highlight-tile__field-value">{{ \Illuminate\Support\Str::limit($circunstancias, 90) }}</span>
                                        </div>
                                    @endif

                                    @if($descripcionRecortada !== '')
                                        <div class="lost-highlight-tile__field lost-highlight-tile__field--description">
                                            <span class="lost-highlight-tile__field-label">Descripción</span>
                                            <span class="lost-highlight-tile__field-value">{{ \Illuminate\Support\Str::limit($descripcionRecortada, 120) }}</span>
                                        </div>
                                    @endif

                                    <dl class="lost-highlight-tile__facts">
                                        <div>
                                            <dt>Fecha</dt>
                                            <dd>{{ optional($reporte->fecha_extravio)->format('d/m/Y') ?? 'No registrada' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Collar</dt>
                                            <dd>{{ $reporte->lleva_collar ? 'Sí' : 'No' }}</dd>
                                        </div>
                                        <div>
                                            <dt>Contacto</dt>
                                            <dd>{{ $reporte->contacto_nombre ?? 'No disponible' }}</dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="lost-highlight-tile__actions">
                                    <a href="{{ route('reportes.show', $reporte) }}" class="lost-highlight-tile__action lost-highlight-tile__action--primary">
                                        Ver reporte
                                    </a>
                                    <a href="{{ route('reportes.index') }}" class="lost-highlight-tile__action lost-highlight-tile__action--ghost">
                                        Ver todos
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <p class="lost-highlight__empty-text">
                    No hay reportes activos en este momento
                </p>
            </div>
        @endif
    </section>

    <!-- <section class="home-grid container" aria-label="Indicadores principales">
        <article class="home-card home-card--alerts" role="region" aria-labelledby="home-card-alerts-title">
            <p class="home-card__eyebrow">Seguimiento activo</p>
            <h2 class="home-card__title" id="home-card-alerts-title">Alertas inteligentes</h2>
            <p class="home-card__body">Recibe notificaciones geolocalizadas y prioriza esfuerzos con información en tiempo real.</p>
        </article>
        <article class="home-card home-card--volunteers" role="region" aria-labelledby="home-card-volunteers-title">
            <p class="home-card__eyebrow">Operación coordinada</p>
            <h2 class="home-card__title" id="home-card-volunteers-title">Red de voluntarios</h2>
            <p class="home-card__body">Activa rutas seguras y asigna tareas con visibilidad total del progreso.</p>
        </article>
        <article class="home-card home-card--history" role="region" aria-labelledby="home-card-history-title">
            <p class="home-card__eyebrow">Información centralizada</p>
            <h2 class="home-card__title" id="home-card-history-title">Historial confiable</h2>
            <p class="home-card__body">Consulta registros, evidencias y decisiones para cada caso sin perder contexto.</p>
        </article>
    </section> -->
</div>
@endsection
