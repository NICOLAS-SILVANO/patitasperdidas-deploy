<div class="card mascota-card h-100 shadow-sm"
     data-id="{{ $mascota->id }}"
     data-nombre="{{ strtolower($mascota->nombre) }}"
     data-raza="{{ strtolower($mascota->raza ?? '') }}"
     data-especie="{{ strtolower($mascota->especie?->nombre ?? '') }}">

    @php($reporte = $mascota->reportes->first())

    <!-- Imagen -->
    <div class="position-relative">
        @if($mascota->foto_url)
            <img src="{{ $mascota->foto_url }}"
                 class="card-img-top"
                 alt="{{ $mascota->nombre }}"
                 style="height: 200px; object-fit: cover;">
        @else
            <div class="bg-secondary d-flex align-items-center justify-content-center"
                 style="height: 200px;">
                <i class="bi bi-camera-fill" style="font-size: 3rem; color: white;"></i>
            </div>
        @endif

        <!-- Badge de especie -->
        <span class="position-absolute top-0 end-0 m-2 badge"
              style="background-color: #8f9b7a;">
            {{ $mascota->especie?->nombre ?? 'Mascota' }}
        </span>
    </div>

    <!-- Cuerpo de la card -->
    <div class="card-body">
        <h5 class="card-title mb-1" style="color: #2f1c12;">{{ $mascota->nombre }}</h5>

        @if($mascota->color_primario)
            <small class="text-muted">{{ $mascota->color_primario }}</small>
        @endif

        <hr class="my-2">

        <!-- Fecha de pérdida -->
        <div class="d-flex align-items-center gap-2 mb-2 small">
            <i class="bi bi-calendar" style="color: #bb5a3a;"></i>
            <span>Perdido: {{ $reporte?->fecha_extravio ? \Carbon\Carbon::parse($reporte->fecha_extravio)->format('d/m/Y') : 'Fecha no disponible' }}</span>
        </div>

        <!-- Ubicación -->
        @if($reporte?->colonia)
            <div class="d-flex align-items-center gap-2 mb-2 small">
                <i class="bi bi-geo-alt" style="color: #bb5a3a;"></i>
                <span>{{ $reporte->colonia }}, {{ $reporte->estado_rep ?? '' }}</span>
            </div>
        @endif

        <!-- Recompensa -->
        @if($reporte?->recompensa && $reporte->monto_recompensa > 0)
            <div class="d-flex align-items-center gap-2 mb-2 small">
                <i class="bi bi-coin" style="color: #d89263;"></i>
                <span class="text-success fw-semibold">Recompensa: ${{ number_format($reporte->monto_recompensa, 2) }}</span>
            </div>
        @endif
    </div>

    <!-- Footer con botones -->
    <div class="card-footer bg-transparent border-top-0 pb-3">
        <div class="d-flex gap-2">
            <!-- Ver en mapa -->
            @if($reporte?->latitud && $reporte?->longitud)
                <a href="#"
                   class="btn btn-sm flex-grow-1 ver-en-mapa"
                   data-lat="{{ $reporte->latitud }}"
                   data-lng="{{ $reporte->longitud }}"
                   data-nombre="{{ $mascota->nombre }}"
                   style="background-color: #8f9b7a; color: white;">
                    <i class="bi bi-map"></i> Ver en mapa
                </a>
            @endif

            <!-- Vista rápida -->
            <button type="button"
                    class="btn btn-sm flex-grow-1 btn-vista-rapida"
                    data-id="{{ $mascota->id }}"
                    style="background-color: #d89263; color: white;">
                <i class="bi bi-eye"></i> Vista rápida
            </button>
        </div>
    </div>
</div>