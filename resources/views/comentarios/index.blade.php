{{-- resources/views/comentarios/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">

            <div class="text-center mb-4">
                <h1>Comunidad</h1>
                <p class="text-muted">Comparte tu opinión sobre nuestra página de mascotas perdidas</p>
            </div>

            {{-- Mensajes flash --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORMULARIO PARA COMENTAR (solo visible para usuarios logueados) --}}
            @auth
                <div class="card shadow-sm mb-5 border-0">
                    <div class="card-header bg-primary text-white rounded-top">
                        <h5 class="mb-0">
                            <i class="fas fa-user-circle"></i>
                            Hola, {{ auth()->user()->name }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('comentarios.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="comentario" class="form-label fw-bold">¿Qué opinas de la página?</label>
                                <textarea class="form-control @error('comentario') is-invalid @enderror"
                                          id="comentario"
                                          name="comentario"
                                          rows="4"
                                          required
                                          placeholder="Escribe tu comentario aquí..."></textarea>
                                @error('comentario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small><i class="fas fa-info-circle"></i> Máximo 2000 caracteres. Sé respetuoso con los demás.</small>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-paper-plane"></i> Publicar comentario
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Mensaje para usuarios no logueados --}}
                <div class="alert alert-info text-center mb-4 shadow-sm">
                    <i class="fas fa-info-circle"></i>
                    <a href="{{ route('login') }}" class="alert-link">Inicia sesión</a> para dejar tu comentario
                </div>
            @endauth

            {{-- LISTA DE COMENTARIOS --}}
            <div class="comentarios-lista">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">
                        <i class="fas fa-comments"></i>
                        Comentarios recientes
                    </h3>
                    <span class="badge bg-secondary fs-6">{{ $comentarios->total() }}</span>
                </div>

                @forelse($comentarios as $comentario)
                    <div class="card mb-3 shadow-sm border-0 comentario-card" id="comentario-{{ $comentario->id }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center gap-3">
                                    {{-- Avatar con inicial --}}
                                    <div class="avatar-inicial rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width: 50px; height: 50px; font-size: 20px; background-color: {{ $comentario->usuario->id % 2 == 0 ? '#643e14' : '#198754' }};">
                                        {{ strtoupper(substr($comentario->usuario->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <strong class="text-primary fs-5">
                                                {{ $comentario->usuario->name }}
                                            </strong>
                                            @if($comentario->usuario->is_admin ?? false)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-shield-alt"></i> Admin
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <i class="fas fa-calendar-alt"></i>
                                            {{ $comentario->created_at->format('d/m/Y H:i') }}
                                            <span class="ms-2">
                                                <i class="fas fa-clock"></i>
                                                {{ $comentario->created_at->diffForHumans() }}
                                            </span>
                                            @if($comentario->created_at != $comentario->updated_at)
                                                <span class="ms-2 text-warning">
                                                    <i class="fas fa-edit"></i> Editado
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Botones de acción --}}
                                @auth
                                    @if($comentario->user_id === auth()->id() || auth()->user()->is_admin)
                                        <div class="btn-group">
                                            {{-- Botón Editar (solo para el dueño) --}}
                                            @if($comentario->user_id === auth()->id())
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $comentario->id }}">
                                                    <i class="fas fa-edit"></i> Editar
                                                </button>
                                            @endif

                                            {{-- Botón Eliminar --}}
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $comentario->id }}">
                                                <i class="fas fa-trash-alt"></i> Eliminar
                                            </button>
                                        </div>
                                    @endif
                                @endauth
                            </div>

                            <div class="mt-3 pt-2">
                                <p class="mb-0 comentario-texto" style="white-space: pre-line; font-size: 1rem; line-height: 1.5;">
                                    {{ e($comentario->comentario) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL DE ELIMINAR COMENTARIO --}}
                    <div class="modal fade" id="deleteModal{{ $comentario->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $comentario->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel{{ $comentario->id }}">
                                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Confirmar eliminación
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="text-center mb-3">
                                        {{-- Icono de advertencia grande --}}
                                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 64px;"></i>
                                    </div>
                                    <h6 class="text-center mb-3">¿Estás seguro de que deseas eliminar este comentario?</h6>

                                    {{-- Comentario a eliminar --}}
                                    <div class="alert alert-light border mt-3">
                                        <strong><i class="fas fa-user me-1"></i>{{ $comentario->usuario->name }} dijo:</strong>
                                        <p class="mb-0 mt-1 text-muted">"{{ Str::limit($comentario->comentario, 150) }}"</p>
                                    </div>

                                    {{-- Mensaje de advertencia según rol --}}
                                    @if(auth()->user()->is_admin && $comentario->user_id !== auth()->id())
                                        <div class="text-center mt-3">
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-shield-alt me-1"></i> Eliminando como administrador
                                            </span>
                                            <p class="text-warning small mb-0 mt-2">
                                                <i class="fas fa-info-circle"></i> Esta acción no se puede deshacer.
                                            </p>
                                        </div>
                                    @else
                                        <p class="text-danger text-center small mb-0 mt-3">
                                            <i class="fas fa-ban me-1"></i> Esta acción es irreversible y no se puede deshacer.
                                        </p>
                                    @endif
                                </div>
                                <div class="modal-footer justify-content-center">
                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                        <i class="fas fa-times me-2"></i>Cancelar
                                    </button>
                                    <form action="{{ route('comentarios.destroy', $comentario->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger px-4">
                                            <i class="fas fa-trash-alt me-2"></i>Sí, eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL DE EDITAR --}}
                    @if($comentario->user_id === auth()->id())
                    <div class="modal fade" id="editModal{{ $comentario->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-edit"></i> Editar comentario
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('comentarios.update', $comentario->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Edita tu comentario</label>
                                            <textarea class="form-control"
                                                      name="comentario"
                                                      rows="4"
                                                      required>{{ old('comentario', $comentario->comentario) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Guardar cambios
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                @empty
                    <div class="alert alert-info text-center py-5 shadow-sm">
                        <i class="fas fa-comment-dots fa-4x mb-3 text-muted"></i>
                        <h4>¡No hay comentarios aún!</h4>
                        <p class="mb-3">Sé el primero en compartir tu opinión sobre la página.</p>
                        @auth
                            <button class="btn btn-primary" onclick="document.querySelector('textarea').focus()">
                                <i class="fas fa-edit"></i> Escribir comentario
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Iniciar sesión para comentar
                            </a>
                        @endauth
                    </div>
                @endforelse

                {{-- Paginación --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $comentarios->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .comentario-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .comentario-card:hover {
        transform: translateX(8px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1) !important;
        border-left-color: #562f13;
    }

    .avatar-inicial {
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .comentario-card:hover .avatar-inicial {
        transform: scale(1.05);
    }

    .comentario-texto {
        color: #2c3e50;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .btn-outline-primary:hover {
        background-color: #5c360e;
        border-color: #5c360e;
        color: white;
    }

    .modal-header.bg-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
    }

    .modal-header.bg-primary {
        background: linear-gradient(135deg, #5c360e, #4a2c0c);
    }
</style>
@endpush

@push('scripts')
@push('scripts')
<script>
    function cerrarAlertas() {
        let alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            } else {
                alert.style.transition = 'opacity 0.2s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 200);
            }
        });
    }
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(cerrarAlertas, 2000);
    });
</script>
@endpush
@endpush