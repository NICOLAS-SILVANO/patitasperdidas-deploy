@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Volver al Panel
        </a>
    </div>

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">
                <i class="bi bi-briefcase"></i>
                {{ $perfil->nombre_negocio }}
            </h1>
            <div>
                @if($perfil->estado === 'pendiente')
                    <span class="badge bg-danger">⏳ Pendiente de Aprobación</span>
                @elseif($perfil->estado === 'activo' && $perfil->verificado)
                    <span class="badge bg-success">✓ Activo y Verificado</span>
                @elseif($perfil->estado === 'suspendido')
                    <span class="badge bg-warning">⚠️ Suspendido</span>
                @else
                    <span class="badge bg-secondary">✕ Inactivo</span>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información del Solicitante -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">👤 Datos del Solicitante</h5>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Nombre:</dt>
                        <dd class="col-sm-8">{{ $perfil->usuario->nombres }} {{ $perfil->usuario->apellidos }}</dd>

                        <dt class="col-sm-4">Email:</dt>
                        <dd class="col-sm-8">
                            <a href="mailto:{{ $perfil->usuario->correo_electronico }}">
                                {{ $perfil->usuario->correo_electronico }}
                            </a>
                        </dd>

                        <dt class="col-sm-4">Teléfono:</dt>
                        <dd class="col-sm-8">{{ $perfil->usuario->telefono ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Estado:</dt>
                        <dd class="col-sm-8">
                            @if($perfil->usuario->estado === 'activo')
                                <span class="badge bg-success">Activo</span>
                            @elseif($perfil->usuario->estado === 'suspendido')
                                <span class="badge bg-warning">Suspendido</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($perfil->usuario->estado) }}</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Solicitud:</dt>
                        <dd class="col-sm-8">{{ $perfil->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Información del Negocio -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">🏪 Información del Negocio</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Nombre del Negocio</h6>
                            <p class="mb-3"><strong>{{ $perfil->nombre_negocio }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Tipo de Negocio</h6>
                            <p class="mb-3"><strong>{{ $perfil->tipo_negocio?->name ?? 'N/A' }}</strong></p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-muted">Descripción</h6>
                        <p>{{ $perfil->descripcion ?? 'Sin descripción' }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">RFC</h6>
                            <p><strong>{{ $perfil->rfc ?? 'N/A' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Teléfono del Negocio</h6>
                            <p><strong>{{ $perfil->telefono_negocio ?? 'N/A' }}</strong></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Email del Negocio</h6>
                            <p>
                                <a href="mailto:{{ $perfil->correo_negocio }}">
                                    {{ $perfil->correo_negocio ?? 'N/A' }}
                                </a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">WhatsApp</h6>
                            <p>
                                @if($perfil->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $perfil->whatsapp) }}" target="_blank">
                                        Abrir WhatsApp
                                    </a>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Facebook</h6>
                            <p>
                                @if($perfil->facebook_negocio)
                                    <a href="{{ $perfil->facebook_negocio }}" target="_blank">
                                        Ver Página
                                    </a>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ubicación -->
    @if($perfil->ubicacion)
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">📍 Ubicación del Negocio</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <dl class="row">
                            <dt class="col-sm-4">Calle:</dt>
                            <dd class="col-sm-8">{{ $perfil->ubicacion->calle ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Colonia:</dt>
                            <dd class="col-sm-8">{{ $perfil->ubicacion->colonia ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Estado:</dt>
                            <dd class="col-sm-8">{{ $perfil->ubicacion->estado_rep ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">País:</dt>
                            <dd class="col-sm-8">{{ $perfil->ubicacion->pais ?? 'México' }}</dd>

                            @if($perfil->ubicacion->referencias)
                                <dt class="col-sm-4">Referencias:</dt>
                                <dd class="col-sm-8">{{ $perfil->ubicacion->referencias }}</dd>
                            @endif
                        </dl>
                    </div>
                    <div class="col-md-6">
                        @if($perfil->ubicacion->latitud && $perfil->ubicacion->longitud)
                            <div id="mapa" style="height: 300px; border-radius: 8px; overflow: hidden;"></div>
                        @endif
                    </div>
                </div>

                @if($perfil->ubicacion->direccion_formateada)
                    <div class="mt-3">
                        <h6 class="text-muted">Dirección Formateada</h6>
                        <p>{{ $perfil->ubicacion->direccion_formateada }}</p>
                    </div>
                @endif

                @if($perfil->ubicacion->google_maps_url)
                    <div class="mt-3">
                        <a href="{{ $perfil->ubicacion->google_maps_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-geo-alt"></i> Abrir en Google Maps
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Información de Verificación -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">✓ Información de Verificación</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Estado de Verificación:</dt>
                <dd class="col-sm-9">
                    @if($perfil->verificado)
                        <span class="badge bg-success">Verificado</span>
                    @else
                        <span class="badge bg-secondary">No Verificado</span>
                    @endif
                </dd>

                @if($perfil->verificado_en)
                    <dt class="col-sm-3">Verificado en:</dt>
                    <dd class="col-sm-9">{{ $perfil->verificado_en->format('d/m/Y H:i') }}</dd>
                @endif

                @if($perfil->verificador)
                    <dt class="col-sm-3">Verificado por:</dt>
                    <dd class="col-sm-9">{{ $perfil->verificador->nombres }} {{ $perfil->verificador->apellidos }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <!-- Acciones -->
    @if($es_super_admin)
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">⚙️ Acciones</h5>
            </div>
            <div class="card-body">
                @if($perfil->estado === 'pendiente')
                    <div class="d-grid gap-2 d-md-flex">
                        <a href="#" class="btn btn-success btn-lg" data-bs-toggle="modal"
                           data-bs-target="#modalAprobar" data-perfil="{{ $perfil->id }}"
                           data-negocio="{{ $perfil->nombre_negocio }}">
                            <i class="bi bi-check-circle"></i> Aprobar Perfil
                        </a>
                        <a href="#" class="btn btn-danger btn-lg" data-bs-toggle="modal"
                           data-bs-target="#modalRechazar" data-perfil="{{ $perfil->id }}"
                           data-negocio="{{ $perfil->nombre_negocio }}">
                            <i class="bi bi-x-circle"></i> Rechazar Perfil
                        </a>
                    </div>
                @elseif($perfil->estado === 'activo' && $perfil->verificado)
                    <div class="d-grid gap-2 d-md-flex">
                        <a href="#" class="btn btn-warning btn-lg" data-bs-toggle="modal"
                           data-bs-target="#modalSuspender" data-perfil="{{ $perfil->id }}"
                           data-negocio="{{ $perfil->nombre_negocio }}">
                            <i class="bi bi-pause-circle"></i> Suspender Perfil
                        </a>
                        <a href="#" class="btn btn-danger btn-lg" data-bs-toggle="modal"
                           data-bs-target="#modalEliminar" data-perfil="{{ $perfil->id }}"
                           data-negocio="{{ $perfil->nombre_negocio }}">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </div>
                @elseif($perfil->estado === 'suspendido')
                    <div class="d-grid gap-2 d-md-flex">
                        <form method="POST" action="{{ route('admin.activar', $perfil) }}" 
                              style="display: inline-block; width: 100%;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg w-100"
                                    onclick="return confirm('¿Reactivar este perfil?')">
                                <i class="bi bi-play-circle"></i> Reactivar Perfil
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <!-- Modales -->
        <!-- Modal Aprobar -->
        <div class="modal fade" id="modalAprobar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">✓ Aprobar Perfil</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.aprobar', $perfil) }}">
                        @csrf
                        <div class="modal-body">
                            <p>¿Confirmas la aprobación de <strong>{{ $perfil->nombre_negocio }}</strong>?</p>
                            <p class="text-muted small">El usuario recibirá acceso a su dashboard de socio comercial.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success">✓ Aprobar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Rechazar -->
        <div class="modal fade" id="modalRechazar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">✕ Rechazar Perfil</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.rechazar', $perfil) }}">
                        @csrf
                        <div class="modal-body">
                            <p>¿Rechazar <strong>{{ $perfil->nombre_negocio }}</strong>?</p>
                            <div class="mb-3">
                                <label class="form-label">Motivo del rechazo</label>
                                <textarea name="motivo" class="form-control" rows="4" required
                                    placeholder="Explica brevemente por qué se rechaza esta solicitud..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">✕ Rechazar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Suspender -->
        <div class="modal fade" id="modalSuspender" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">⚠️ Suspender Perfil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.suspender', $perfil) }}">
                        @csrf
                        <div class="modal-body">
                            <p>¿Suspender <strong>{{ $perfil->nombre_negocio }}</strong>?</p>
                            <div class="mb-3">
                                <label class="form-label">Motivo de la suspensión</label>
                                <textarea name="motivo" class="form-control" rows="4" required
                                    placeholder="Describe el motivo de la suspensión..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-warning">⚠️ Suspender</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Eliminar -->
        <div class="modal fade" id="modalEliminar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">🗑️ Eliminar Perfil</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.eliminar', $perfil) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <div class="alert alert-danger">
                                ⚠️ <strong>Atención:</strong> Esta acción no se puede deshacer. Se eliminará el perfil y la cuenta del usuario.
                            </div>
                            <p>¿Confirmas la eliminación permanente de <strong>{{ $perfil->nombre_negocio }}</strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">🗑️ Eliminar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Como revisor, puedes visualizar esta solicitud pero las acciones de aprobación están reservadas para SuperAdmins.
        </div>
    @endif
</div>

<!-- Google Maps Script -->
@if($perfil->ubicacion?->latitud && $perfil->ubicacion?->longitud)
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lat = {{ $perfil->ubicacion->latitud }};
            const lng = {{ $perfil->ubicacion->longitud }};
            const ubicacion = { lat, lng };

            const mapa = new google.maps.Map(document.getElementById('mapa'), {
                zoom: 15,
                center: ubicacion,
            });

            new google.maps.Marker({
                position: ubicacion,
                map: mapa,
            });
        });
    </script>
@endif

@endsection
