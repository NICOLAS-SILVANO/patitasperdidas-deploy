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
                <a class="home-hero__cta" href="{{ route('login') }}">Explorar reportes</a>
                <a class="home-hero__ghost" href="{{ route('register') }}">Registrar un caso</a>
            @else
                <a class="home-hero__cta" href="#">Explorar reportes</a>
                <a class="home-hero__ghost" href="#">Registrar un caso</a>
            @endguest
        </div>
            @guest
                <p class="home-hero__notice">Accede o crea tu cuenta para activar las acciones y módulos interactivos.</p>
            @endguest
        </div>
    </header>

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
