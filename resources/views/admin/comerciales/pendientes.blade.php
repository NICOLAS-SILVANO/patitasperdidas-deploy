@extends('layouts.app')

@section('title', 'Socios pendientes - Admin')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-0">Solicitudes de socios comerciales</h1>
            <p class="text-muted mb-0">Revisa y aprueba o rechaza cada solicitud.</p>
        </div>
        <span class="badge bg-warning text-dark fs-6">
            {{ $perfiles->total() }} pendiente{{ $perfiles->total() !== 1 ? 's' : '' }}
        </span>
    </div>

    @if($perfiles->count() === 0)
        <div class="text-center py-5">
            <i class="bi bi-emoji-smile display-4 text-success" aria-hidden="true"></i>
            <h5 class="mt-3 text-muted">No hay solicitudes pendientes</h5>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach($perfiles as $perfil)
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center g-3">

                            {{-- Logo --}}
                            <div class="col-auto">
                                <div class="rounded-circle overflow-hidden border"
                                     style="width: 52px; height: 52px;">
                                    @if($perfil->logo)
                                        <img src="{{ asset('storage/' . $perfil->logo) }}"
                                             alt="{{ $perfil->nombre_negocio }}"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center fw-bold text-white fs-5"
                                             style="background: var(--pp-primary);">
                                            {{ mb_substr($perfil->nombre_negocio, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="col-md-4">
                                <div class="fw-semibold">{{ $perfil->nombre_negocio }}</div>
                                <div class="small text-muted">
                                    @if($perfil->tipo_negocio)
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <i class="bi {{ $perfil->tipo_negocio->icono() }}" aria-hidden="true"></i>
                                            <span>{{ $perfil->tipo_negocio->etiqueta() }}</span>
                                        </span>
                                    @else
                                        —
                                    @endif
                                </div>
                                <div class="small text-muted">
                                    {{ $perfil->usuario->nombres ?? '—' }}
                                    · {{ $perfil->usuario->correo ?? '—' }}
                                </div>
                            </div>

                            {{-- Pago --}}
                            <div class="col-md-3">
                                @php
                                    $ultimaSuscripcion = $perfil->suscripciones->first();
                                    $pago = $ultimaSuscripcion?->pago;
                                @endphp
                                @if($pago)
                                    <div class="small fw-semibold">
                                        ${{ number_format($pago->monto, 2) }} MXN
                                    </div>
                                    <div class="small text-muted">
                                        {{ $pago->metodo_pago === 'transferencia' ? 'Transferencia SPEI' : 'Pago OXXO' }}
                                    </div>
                                    <div class="small text-muted">
                                        {{ $perfil->created_at->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span class="small text-muted">Sin pago aún</span>
                                @endif
                            </div>

                            {{-- Estado badge --}}
                            <div class="col-md-1">
                                <span class="badge
                                    {{ $perfil->estado === 'pendiente' ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                    {{ ucfirst($perfil->estado) }}
                                </span>
                            </div>

                            {{-- Acciones --}}
                            <div class="col-md-3 d-flex gap-2 flex-wrap justify-content-end">

                                <a href="{{ route('admin.comerciales.detalle', $perfil) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Ver detalle
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.aprobar', $perfil) }}"
                                      onsubmit="return confirm('¿Aprobar a {{ addslashes($perfil->nombre_negocio) }} como socio comercial?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                                        <span>Aprobar</span>
                                    </button>
                                </form>

                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalRechazar{{ $perfil->id }}">
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                                        <span>Rechazar</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal rechazar --}}
                <div class="modal fade"
                     id="modalRechazar{{ $perfil->id }}"
                     tabindex="-1"
                     aria-labelledby="modalRechazarLabel{{ $perfil->id }}"
                     aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalRechazarLabel{{ $perfil->id }}">
                                    Rechazar solicitud — {{ $perfil->nombre_negocio }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.rechazar', $perfil) }}">
                                @csrf
                                <div class="modal-body">
                                    <label for="motivo{{ $perfil->id }}" class="form-label fw-semibold">
                                        Motivo del rechazo <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="motivo{{ $perfil->id }}"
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
            @endforeach
        </div>

        <div class="mt-4">
            {{ $perfiles->links() }}
        </div>
    @endif

</div>
@endsection
