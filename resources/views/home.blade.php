@extends('layouts.app')

@php
    $navItems = [
        [
            'label' => 'Explorar',
            'items' => ['Mapa de casos', 'Alertas activas', 'Centros de apoyo'],
        ],
        [
            'label' => 'Comunidad',
            'items' => ['Voluntarios', 'Historias recientes', 'Eventos locales'],
        ],
        [
            'label' => 'Servicios',
            'items' => ['Consultas veterinarias', 'Alianzas', 'Donaciones'],
        ],
        [
            'label' => 'Contacto',
            'items' => ['Soporte', 'Prensa', 'Preguntas frecuentes'],
        ],
    ];
@endphp

@section('main-class', 'home-main')

@section('navbar')
<nav class="home-nav">
    <div class="home-nav__container container">
        <a class="home-nav__brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/brand/patitas-logo.jpg') }}" alt="Logotipo PatitasPerdidas">
            <span class="brand-text">{{ config('app.name', 'PatitasPerdidas') }}</span>
        </a>

        <ul class="home-nav__menu">
            @foreach ($navItems as $navItem)
                <li class="home-nav__item">
                    <button class="home-nav__trigger" type="button">
                        <span>{{ $navItem['label'] }}</span>
                        <span class="home-nav__chevron" aria-hidden="true"></span>
                    </button>
                    <div class="home-nav__dropdown" role="menu">
                        @foreach ($navItem['items'] as $subIndex => $subItem)
                            <a class="home-nav__link" href="#" role="menuitem" style="--item-index: {{ $subIndex }};">
                                {{ $subItem }}
                            </a>
                        @endforeach
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="home-nav__profile">
            <div class="home-nav__welcome">
                <span class="home-nav__eyebrow">Sesión activa</span>
                <span class="home-nav__username">{{ auth()->user()->nombres ?? auth()->user()->name }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="home-nav__logout" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>
@endsection

@section('content')
<div class="home-shell">
    <header class="home-hero container">
        <p class="home-hero__eyebrow">Bienvenido de nuevo</p>
        <h1 class="home-hero__title">Unimos a la comunidad para reconectar a cada mascota con su familia</h1>
        <p class="home-hero__description">
            Centraliza reportes, gestiona alertas y coordina voluntarios desde un solo lugar.
            Diseñamos esta plataforma para que cada segundo cuente cuando una mascota se pierde.
        </p>
        <div class="home-hero__actions">
            <a class="home-hero__cta" href="#">Explorar reportes</a>
            <a class="home-hero__ghost" href="#">Registrar un caso</a>
        </div>
    </header>

    <section class="home-grid container" aria-label="Indicadores principales">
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
    </section>
</div>
@endsection