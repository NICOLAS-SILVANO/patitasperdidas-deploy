@extends('layouts.app')

@section('title', 'Mi Negocio - ' . config('app.name'))

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Cabecera del negocio --}}
    <div class="rounded-3 mb-4 overflow-hidden"
         style="border: 1px solid var(--bs-border-color, #dee2e6);">
        {{-- Banner --}}
        <div style="height: 160px; background: var(--pp-primary); position: relative; overflow: hidden;">
            @if($perfil->banner)
                <img src="{{ asset('storage/' . $perfil->banner) }}"
                     alt="Banner"
                     style="width: 100%; height: 100%; object-fit: cover;">
            @endif
            <div style="position: absolute; top: 12px; right: 16px; display: flex; gap: 8px;">
                     <a href="{{ route('comercial.editar') }}"
                         class="btn btn-sm btn-light">
                          <i class="bi bi-pencil-square me-1"></i>
                          Editar perfil
                     </a>
            </div>
        </div>

        {{-- Logo + info --}}
        <div class="p-4 d-flex gap-4 align-items-start" style="background: white;">
            <div class="rounded-circle overflow-hidden border border-3 border-white shadow"
                 style="width: 80px; height: 80px; min-width: 80px; margin-top: -40px;">
                @if($perfil->logo)
                    <img src="{{ asset('storage/' . $perfil->logo) }}"
                         alt="{{ $perfil->nombre_negocio }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center fw-bold text-white fs-3"
                         style="background: var(--pp-primary);">
                        {{ mb_substr($perfil->nombre_negocio, 0, 1) }}
                    </div>
                @endif
            </div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="fw-bold mb-0">{{ $perfil->nombre_negocio }}</h2>
                    <span class="badge d-inline-flex align-items-center gap-1" style="background: var(--pp-sage);">
                        <i class="bi bi-patch-check-fill"></i>
                        Verificado
                    </span>
                </div>
                @if($perfil->eslogan)
                    <p class="text-muted mb-1">{{ $perfil->eslogan }}</p>
                @endif
                <div class="d-flex gap-3 flex-wrap small text-muted">
                    <span class="d-inline-flex align-items-center gap-1">
                        <i class="bi {{ $perfil->tipo_negocio?->icono() }}"></i>
                        {{ $perfil->tipo_negocio?->etiqueta() }}
                    </span>
                    @if($perfil->telefono_negocio)
                        <span class="d-inline-flex align-items-center gap-1">
                            <i class="bi bi-telephone"></i>
                            {{ $perfil->telefono_negocio }}
                        </span>
                    @endif
                    @if($perfil->correo_negocio)
                        <span class="d-inline-flex align-items-center gap-1">
                            <i class="bi bi-envelope"></i>
                            {{ $perfil->correo_negocio }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Estado suscripción --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 rounded-3 h-100" style="background: #f0f7f4; border: 1px solid #b2dfdb;">
                <div class="text-muted small mb-1">Suscripción</div>
                @if($suscripcion && $suscripcion->estaActiva())
                    <div class="fw-bold text-success fs-5 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        Activa
                    </div>
                    <div class="small text-muted">
                        Vence el {{ $suscripcion->periodo_fin->format('d/m/Y') }}
                        · {{ $suscripcion->diasRestantes() }} días restantes
                    </div>
                @else
                    <div class="fw-bold text-danger fs-5 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Vencida
                    </div>
                    <div class="small text-muted">Renueva para mantener tu perfil activo</div>
                    <a href="{{ route('comercial.pago', $perfil) }}" class="btn btn-sm btn-warning mt-2">
                        Renovar ahora
                    </a>
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded-3 h-100" style="background: #f8f9fa; border: 1px solid #dee2e6;">
                <div class="text-muted small mb-1">Productos publicados</div>
                <div class="fw-bold fs-3">{{ $productos->total() ?? $productos->count() }}</div>
                <a href="#" class="small text-primary d-inline-flex align-items-center gap-1">
                    Gestionar productos
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded-3 h-100" style="background: #f8f9fa; border: 1px solid #dee2e6;">
                <div class="text-muted small mb-1">Servicios publicados</div>
                <div class="fw-bold fs-3">{{ $servicios->total() ?? $servicios->count() }}</div>
                <a href="#" class="small text-primary d-inline-flex align-items-center gap-1">
                    Gestionar servicios
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Acciones principales --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="p-4 rounded-3 text-center h-100 d-flex flex-column align-items-center justify-content-center"
                 style="border: 2px dashed var(--bs-border-color, #dee2e6); cursor: pointer;"
                 onclick="alert('Próximamente: módulo de productos')">
                <i class="bi bi-box-seam" style="font-size: 2.5rem;"></i>
                <div class="fw-semibold mt-2">Agregar producto</div>
                <div class="text-muted small">Publica artículos con precio, stock e imágenes</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 rounded-3 text-center h-100 d-flex flex-column align-items-center justify-content-center"
                 style="border: 2px dashed var(--bs-border-color, #dee2e6); cursor: pointer;"
                 onclick="alert('Próximamente: módulo de servicios')">
                <i class="bi bi-tools" style="font-size: 2.5rem;"></i>
                <div class="fw-semibold mt-2">Agregar servicio</div>
                <div class="text-muted small">Publica tus servicios con precios y modalidad</div>
            </div>
        </div>
    </div>

    {{-- Últimos productos --}}
    @if($productos->count() > 0)
        <div class="mb-4">
            <h5 class="fw-semibold mb-3">Últimos productos</h5>
            <div class="row g-3">
                @foreach($productos as $producto)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="fw-semibold">{{ $producto->nombre }}</div>
                                <div class="text-muted small">{{ $producto->descripcion }}</div>
                                <div class="mt-2 fw-bold" style="color: var(--pp-primary);">
                                    ${{ number_format($producto->precio, 2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Últimos servicios --}}
    @if($servicios->count() > 0)
        <div class="mb-4">
            <h5 class="fw-semibold mb-3">Últimos servicios</h5>
            <div class="row g-3">
                @foreach($servicios as $servicio)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="fw-semibold">{{ $servicio->nombre }}</div>
                                <div class="text-muted small">{{ $servicio->descripcion }}</div>
                                @if($servicio->precio_desde)
                                    <div class="mt-2 fw-bold" style="color: var(--pp-primary);">
                                        Desde ${{ number_format($servicio->precio_desde, 2) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
