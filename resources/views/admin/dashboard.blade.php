@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">
                <i class="bi bi-clipboard-check"></i>
                Panel de Administración
            </h1>
            <p class="text-muted">
                @if($es_super_admin)
                    <span class="badge bg-danger">👑 SuperAdmin</span>
                @else
                    <span class="badge bg-info">👁️ Revisor</span>
                @endif
            </p>
        </div>
    </div>

    <!-- Mensajes de alerta -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {!! session('warning') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('danger'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {!! session('danger') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-danger">
                <div class="card-body">
                    <h5 class="card-title text-muted">Pendientes</h5>
                    <h2 class="text-danger">{{ $estadisticas['pendientes'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h5 class="card-title text-muted">Activos</h5>
                    <h2 class="text-success">{{ $estadisticas['activos'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h5 class="card-title text-muted">Rechazados</h5>
                    <h2 class="text-warning">{{ $estadisticas['rechazados'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total</h5>
                    <h2 class="text-info">{{ $estadisticas['total'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y búsqueda -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o email..."
                        value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="pendiente" {{ $estado_filtro === 'pendiente' ? 'selected' : '' }}>Pendientes</option>
                        <option value="activos" {{ $estado_filtro === 'activos' ? 'selected' : '' }}>Activos</option>
                        <option value="rechazados" {{ $estado_filtro === 'rechazados' ? 'selected' : '' }}>Rechazados</option>
                        <option value="todos" {{ $estado_filtro === 'todos' ? 'selected' : '' }}>Todos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de perfiles -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Negocio</th>
                        <th>Solicitante</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Solicitud</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perfiles as $perfil)
                        <tr>
                            <td>
                                <strong>{{ $perfil->nombre_negocio }}</strong>
                            </td>
                            <td>
                                <div class="small">{{ $perfil->usuario->nombres }} {{ $perfil->usuario->apellidos }}</div>
                                <div class="text-muted small">{{ $perfil->usuario->correo_electronico }}</div>
                            </td>
                            <td>{{ $perfil->tipo_negocio?->name }}</td>
                            <td>
                                @if($perfil->estado === 'pendiente')
                                    <span class="badge bg-danger">⏳ Pendiente</span>
                                @elseif($perfil->estado === 'activo' && $perfil->verificado)
                                    <span class="badge bg-success">✓ Activo</span>
                                @elseif($perfil->estado === 'suspendido')
                                    <span class="badge bg-warning">⚠️ Suspendido</span>
                                @else
                                    <span class="badge bg-secondary">✕ Inactivo</span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $perfil->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                <a href="{{ route('admin.solicitud.detalle', $perfil) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Ver
                                </a>

                                @if($es_super_admin)
                                    @if($perfil->estado === 'pendiente')
                                        <a href="#" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                           data-bs-target="#modalAprobar" data-perfil="{{ $perfil->id }}"
                                           data-negocio="{{ $perfil->nombre_negocio }}">
                                            <i class="bi bi-check"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                           data-bs-target="#modalRechazar" data-perfil="{{ $perfil->id }}"
                                           data-negocio="{{ $perfil->nombre_negocio }}">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    @endif

                                    @if($perfil->estado !== 'suspendido' && $perfil->estado !== 'inactivo')
                                        <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                           data-bs-target="#modalSuspender" data-perfil="{{ $perfil->id }}"
                                           data-negocio="{{ $perfil->nombre_negocio }}">
                                            <i class="bi bi-pause"></i>
                                        </a>
                                    @endif

                                    @if($perfil->estado === 'suspendido')
                                        <form method="POST" 
                                              action="{{ route('admin.activar', $perfil) }}"
                                              style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('¿Activar este perfil?')">
                                                <i class="bi bi-play"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                       data-bs-target="#modalEliminar" data-perfil="{{ $perfil->id }}"
                                       data-negocio="{{ $perfil->nombre_negocio }}">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No hay perfiles para mostrar
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($perfiles->hasPages())
            <div class="card-footer">
                {{ $perfiles->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modales de SuperAdmin -->
@if($es_super_admin)
    <!-- Modal Aprobar -->
    <div class="modal fade" id="modalAprobar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">✓ Aprobar Perfil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="formAprobar">
                    @csrf
                    <div class="modal-body">
                        <p>¿Confirmas la aprobación de <strong id="negocioAprobar"></strong>?</p>
                        <p class="text-muted small">Este perfil comercial será activado y el usuario recibirá acceso a su dashboard.</p>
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
                <form method="POST" id="formRechazar">
                    @csrf
                    <div class="modal-body">
                        <p>¿Rechazar <strong id="negocioRechazar"></strong>?</p>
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
                <form method="POST" id="formSuspender">
                    @csrf
                    <div class="modal-body">
                        <p>¿Suspender <strong id="negocioSuspender"></strong>?</p>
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
                <form method="POST" id="formEliminar">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <div class="alert alert-danger">
                            ⚠️ <strong>Atención:</strong> Esta acción no se puede deshacer. Se eliminará el perfil comercial y la cuenta del usuario.
                        </div>
                        <p>¿Confirmas la eliminación permanente de <strong id="negocioEliminar"></strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">🗑️ Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal Aprobar
    const modalAprobar = document.getElementById('modalAprobar');
    if (modalAprobar) {
        modalAprobar.addEventListener('show.bs.modal', function(e) {
            const perfil = e.relatedTarget.dataset.perfil;
            const negocio = e.relatedTarget.dataset.negocio;
            document.getElementById('negocioAprobar').textContent = negocio;
            document.getElementById('formAprobar').action = 
                `{{ route('admin.aprobar', '') }}/${perfil}`;
        });
    }

    // Modal Rechazar
    const modalRechazar = document.getElementById('modalRechazar');
    if (modalRechazar) {
        modalRechazar.addEventListener('show.bs.modal', function(e) {
            const perfil = e.relatedTarget.dataset.perfil;
            const negocio = e.relatedTarget.dataset.negocio;
            document.getElementById('negocioRechazar').textContent = negocio;
            document.getElementById('formRechazar').action = 
                `{{ route('admin.rechazar', '') }}/${perfil}`;
        });
    }

    // Modal Suspender
    const modalSuspender = document.getElementById('modalSuspender');
    if (modalSuspender) {
        modalSuspender.addEventListener('show.bs.modal', function(e) {
            const perfil = e.relatedTarget.dataset.perfil;
            const negocio = e.relatedTarget.dataset.negocio;
            document.getElementById('negocioSuspender').textContent = negocio;
            document.getElementById('formSuspender').action = 
                `{{ route('admin.suspender', '') }}/${perfil}`;
        });
    }

    // Modal Eliminar
    const modalEliminar = document.getElementById('modalEliminar');
    if (modalEliminar) {
        modalEliminar.addEventListener('show.bs.modal', function(e) {
            const perfil = e.relatedTarget.dataset.perfil;
            const negocio = e.relatedTarget.dataset.negocio;
            document.getElementById('negocioEliminar').textContent = negocio;
            document.getElementById('formEliminar').action = 
                `{{ route('admin.eliminar', '') }}/${perfil}`;
        });
    }
});
</script>

@endsection
