@extends('layouts.app')

@section('title', 'Reportes de Mascotas Perdidas - ' . config('app.name'))

@section('content')
<div class="lost-board">
    <div class="container">
    <div class="lost-board__hero">
        <p class="lost-board__eyebrow">Red de búsqueda activa</p>
        <h1 class="lost-board__title">Mascotas Perdidas</h1>
        <p class="lost-board__subtitle">
            Estas mascotas están esperando volver a casa. Si reconoces alguna, usa el contacto o reporta un avistamiento para avisar de inmediato.
        </p>
    </div>

    @if(Auth::check())
        <div class="perfil-alert perfil-alert--info lost-board__alert">
            <strong>¿Tienes información?</strong>
            Comparte tu avistamiento desde el botón "Reportar Avistamiento" en cada tarjeta.
        </div>
    @else
        <div class="perfil-alert perfil-alert--warning lost-board__alert">
            <strong>¿Quieres ayudar?</strong>
            <a class="lost-board__alert-link" href="{{ route('register') }}">Crea una cuenta</a> para enviar avistamientos verificados.
        </div>
    @endif

    @if($reportes->count() > 0)
        <div class="lost-board__grid">
            @foreach($reportes as $reporte)
                @php($mascota = $reporte->mascota)
                @php($fotoPrincipal = $mascota?->foto_url ?? $reporte->fotos->first()?->foto_url ?? asset('images/hero-background.jpg'))
                @php($ubicacion = $reporte->ubicacion_perdida)

                <article class="lost-board-card">
                    <div class="lost-board-card__media">
                        <img src="{{ $fotoPrincipal }}" alt="{{ $mascota?->nombre ?? 'Mascota perdida' }}" loading="lazy">
                        <span class="lost-board-card__badge">Perdida</span>
                        @if($reporte->recompensa && $reporte->monto_recompensa)
                            <span class="lost-board-card__badge lost-board-card__badge--reward">
                                Recompensa ${{ number_format($reporte->monto_recompensa, 0) }}
                            </span>
                        @endif
                    </div>

                    <div class="lost-board-card__body">
                        <div class="lost-board-card__header">
                            <div>
                                <p class="lost-board-card__eyebrow">Reporte #{{ str_pad((string) $reporte->id, 4, '0', STR_PAD_LEFT) }}</p>
                                <h3 class="lost-board-card__name">{{ $mascota?->nombre ?? 'Sin nombre' }}</h3>
                                <p class="lost-board-card__location">{{ $ubicacion ?: 'Ubicación no especificada' }}</p>
                            </div>
                            <p class="lost-board-card__time">{{ $reporte->fecha_extravio?->diffForHumans() ?? 'Sin fecha' }}</p>
                        </div>

                        <dl class="lost-board-card__facts">
                            <div>
                                <dt>Fecha de extravío</dt>
                                <dd>{{ optional($reporte->fecha_extravio)->format('d/m/Y') ?? 'No registrada' }}</dd>
                            </div>
                            <div>
                                <dt>Lleva collar</dt>
                                <dd>{{ $reporte->lleva_collar ? 'Sí' : 'No' }}</dd>
                            </div>
                            <div>
                                <dt>Contacto</dt>
                                <dd>{{ $reporte->contacto_nombre ?? 'Sin contacto' }}</dd>
                            </div>
                            <div>
                                <dt>Recompensa</dt>
                                <dd>{{ $reporte->recompensa ? ('$' . number_format($reporte->monto_recompensa ?? 0, 2)) : 'No aplica' }}</dd>
                            </div>
                        </dl>

                        @if($reporte->descripcion)
                            <p class="lost-board-card__description">
                                {{ \Illuminate\Support\Str::limit($reporte->descripcion, 180) }}
                            </p>
                        @endif
                    </div>

                    <div class="lost-board-card__actions">
                        <a class="lost-board-card__action lost-board-card__action--primary" href="{{ route('reportes.show', $reporte) }}">
                            Ver detalles
                        </a>
                        <a class="lost-board-card__action lost-board-card__action--ghost" href="{{ route('reportes.show', $reporte) }}#avistamientos">
                            Reportar avistamiento
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="lost-board__pagination">
            {{ $reportes->links() }}
        </div>
    @else
        <div class="lost-board__empty">
            <div class="lost-board__empty-icon" aria-hidden="true">🐾</div>
            <h3>¡Excelente noticia!</h3>
            <p>Todas las mascotas han sido registradas como encontradas. Vuelve más tarde para continuar apoyando.</p>
        </div>
    @endif
    </div>
</div>
@endsection
