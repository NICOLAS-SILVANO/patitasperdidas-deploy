@extends('layouts.app')

@section('title', $perfil->nombre_negocio . ' - Admin')

@section('content')
<div class="container py-4" style="max-width: 860px;">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('admin.pendientes') }}" class="text-decoration-none text-muted small">
            ← Regresar a pendientes
        </a>
    </div>

    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="rounded-circle overflow-hidden border"
             style="width: 64px; height: 64px; min-width: 64px;">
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
        <div>
            <h1 class="fw-bold mb-0">{{ $perfil->nombre_negocio }}</h1>
            <span class="badge
                {{ $perfil->estado === 'pendiente' ? 'bg-warning text-dark' :
                   ($perfil->estado === 'activo' ? 'bg-success' : 'bg-secondary') }}">
                {{ ucfirst($perfil->estado) }}
            </span>
            @if($perfil->verificado)
                <span class="badge bg-info ms-1">Verificado</span>
            @endif
        </div>
    </div>

    <div class="row g-4">

        {{-- Columna izquierda: info del negocio --}}
        <div class="col-md-7">

            {{-- Banner --}}
            @if($perfil->banner)
                <div class="rounded-3 overflow-hidden mb-3" style="max-height: 120px;">
                    <img src="{{ asset('storage/' . $perfil->banner) }}"
                         alt="Banner"
                         style="width: 100%; object-fit: cover; max-height: 120px;">
                </div>
            @endif

            {{-- Datos del negocio --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent fw-semibold">Datos del negocio</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Tipo</dt>
                        <dd class="col-sm-7">
                            @if($perfil->tipo_negocio)
                                <span class="d-inline-flex align-items-center gap-2">
                                    <i class="bi {{ $perfil->tipo_negocio->icono() }}" aria-hidden="true"></i>
                                    <span>{{ $perfil->tipo_negocio->etiqueta() }}</span>
                                </span>
                            @else
                                —
                            @endif
                        </dd>

                        @if($perfil->eslogan)
                            <dt class="col-sm-5 text-muted">Eslogan</dt>
                            <dd class="col-sm-7">{{ $perfil->eslogan }}</dd>
                        @endif

                        <dt class="col-sm-5 text-muted">Descripción</dt>
                        <dd class="col-sm-7">{{ $perfil->descripcion ?? '—' }}</dd>

                        @if($perfil->telefono_negocio)
                            <dt class="col-sm-5 text-muted">Teléfono</dt>
                            <dd class="col-sm-7">{{ $perfil->telefono_negocio }}</dd>
                        @endif

                        @if($perfil->whatsapp)
                            <dt class="col-sm-5 text-muted">WhatsApp</dt>
                            <dd class="col-sm-7">{{ $perfil->whatsapp }}</dd>
                        @endif

                        @if($perfil->correo_negocio)
                            <dt class="col-sm-5 text-muted">Correo</dt>
                            <dd class="col-sm-7">{{ $perfil->correo_negocio }}</dd>
                        @endif

                        @if($perfil->sitio_web)
                            <dt class="col-sm-5 text-muted">Sitio web</dt>
                            <dd class="col-sm-7">
                                <a href="{{ $perfil->sitio_web }}" target="_blank" rel="noopener noreferrer">
                                    {{ $perfil->sitio_web }}
                                </a>
                            </dd>
                        @endif

                        @if($perfil->rfc)
                            <dt class="col-sm-5 text-muted">RFC</dt>
                            <dd class="col-sm-7">{{ $perfil->rfc }}</dd>
                        @endif

                        <dt class="col-sm-5 text-muted">Registrado</dt>
                        <dd class="col-sm-7">{{ $perfil->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Datos del usuario --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent fw-semibold">Usuario solicitante</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Nombre</dt>
                        <dd class="col-sm-7">
                            {{ trim(($perfil->usuario->nombres ?? '') . ' ' . ($perfil->usuario->apellidos ?? '')) ?: '—' }}
                        </dd>
                        <dt class="col-sm-5 text-muted">Correo</dt>
                        <dd class="col-sm-7">{{ $perfil->usuario->correo ?? '—' }}</dd>
                        <dt class="col-sm-5 text-muted">Rol actual</dt>
                        <dd class="col-sm-7">{{ $perfil->usuario->rol?->value ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Columna derecha: pago + acciones --}}
        <div class="col-md-5">

            {{-- Info de pago --}}
            @php
                $suscripcion = $perfil->suscripciones->first();
                $pago = $suscripcion?->pago;
            @endphp
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent fw-semibold">Pago registrado</div>
                <div class="card-body">
                    @if($pago)
                        <dl class="row mb-0">
                            <dt class="col-sm-6 text-muted">Monto</dt>
                            <dd class="col-sm-6 fw-bold">
                                ${{ number_format($pago->monto, 2) }} {{ strtoupper($pago->moneda ?? 'MXN') }}
                            </dd>
                            <dt class="col-sm-6 text-muted">Método</dt>
                            <dd class="col-sm-6">
                                {{ $pago->metodo_pago === 'transferencia' ? 'Transferencia SPEI' : 'Pago OXXO' }}
                            </dd>
                            <dt class="col-sm-6 text-muted">Referencia</dt>
                            <dd class="col-sm-6">{{ $pago->referencia_externa ?? '—' }}</dd>
                            <dt class="col-sm-6 text-muted">Estado</dt>
                            <dd class="col-sm-6">
                                <span class="badge {{ $pago->estado === 'completado' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($pago->estado) }}
                                </span>
                            </dd>
                            <dt class="col-sm-6 text-muted">Fecha</dt>
                            <dd class="col-sm-6">{{ $pago->created_at->format('d/m/Y H:i') }}</dd>
                        </dl>

                        {{-- Comprobante --}}
                        @php
                            $respuesta = $pago->respuesta_proveedor;
                            $comprobante = is_array($respuesta) ? ($respuesta['comprobante'] ?? null) : null;
                        @endphp
                        @if($comprobante)
                            <div class="mt-3">
                                <div class="text-muted small mb-1">Comprobante</div>
                                @if(in_array(pathinfo($comprobante, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'webp']))
                                    <a href="{{ asset('storage/' . $comprobante) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $comprobante) }}"
                                             alt="Comprobante"
                                             class="img-fluid rounded border"
                                             style="max-height: 180px;">
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $comprobante) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                                        <span>Ver comprobante (PDF)</span>
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="mt-2 small text-muted">Sin comprobante adjunto</div>
                        @endif
                    @else
                        <div class="text-muted small">No hay pago registrado.</div>
                    @endif
                </div>
            </div>

            {{-- Acciones --}}
            @if($perfil->estado !== 'activo' || !$perfil->verificado)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-transparent fw-semibold">Acciones</div>
                    <div class="card-body d-flex flex-column gap-2">

                        <form method="POST"
                              action="{{ route('admin.aprobar', $perfil) }}"
                              onsubmit="return confirm('¿Aprobar a {{ addslashes($perfil->nombre_negocio) }} como socio comercial?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-check-lg" aria-hidden="true"></i>
                                <span>Aprobar solicitud</span>
                            </button>
                        </form>

                        <button type="button"
                                class="btn btn-outline-danger w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#modalRechazar">
                            <span class="d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                                <span>Rechazar solicitud</span>
                            </span>
                        </button>

                    </div>
                </div>
            @else
                <div class="alert alert-success">
                    ✅ Este perfil ya fue aprobado y está activo.
                </div>
            @endif

        </div>
    </div>

</div>

{{-- Modal rechazar --}}
<div class="modal fade"
     id="modalRechazar"
     tabindex="-1"
     aria-labelledby="modalRechazarLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRechazarLabel">
                    Rechazar solicitud — {{ $perfil->nombre_negocio }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.rechazar', $perfil) }}">
                @csrf
                <div class="modal-body">
                    <label for="motivo" class="form-label fw-semibold">
                        Motivo del rechazo <span class="text-danger">*</span>
                    </label>
                    <textarea id="motivo"
                              name="motivo"
                              rows="4"
                              class="form-control"
                              required
                              placeholder="Describe por qué se rechaza esta solicitud…"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-danger">
                        Confirmar rechazo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
