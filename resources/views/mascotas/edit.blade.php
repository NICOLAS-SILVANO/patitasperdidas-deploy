@extends('layouts.app')

@section('title', 'Editar ' . $mascota->nombre . ' - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- Card de edición --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Editar Mascota</h1>
                    </div>

                    {{-- Errores de validación --}}
                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulario de edición --}}
                    <form action="{{ route('mascotas.update', $mascota) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Foto actual (si existe) --}}
                        <div class="mb-4">
                            <label class="form-label text-center d-block">Foto de tu mascota</label>
                            <div class="d-flex flex-column align-items-center gap-3 mb-3">
                                <img id="fotoPreview" 
                                     src="{{ $mascota->foto_url }}" 
                                     alt="Vista previa"
                                     class="rounded"
                                     style="width: 100%; max-width: 400px; height: 200px; object-fit: cover; border: 4px solid var(--pp-primary);">
                            </div>
                            <input 
                                type="file" 
                                class="form-control @error('foto_principal') is-invalid @enderror" 
                                id="foto_principal" 
                                name="foto_principal"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="previewImage(this)">
                            <small class="text-muted">Dejar vacío para mantener la foto actual. JPG, PNG o WEBP. Máximo 5MB</small>
                            @error('foto_principal')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre de la mascota <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('nombre') is-invalid @enderror" 
                                id="nombre" 
                                name="nombre" 
                                value="{{ old('nombre', $mascota->nombre) }}"
                                required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tipo --}}
                        <div class="mb-3">
                            <label for="tipo" class="form-label">
                                Tipo de mascota <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-control @error('tipo') is-invalid @enderror" 
                                id="tipo" 
                                name="tipo"
                                required>
                                <option value="">Selecciona el tipo</option>
                                <option value="perro" {{ old('tipo', $mascota->tipo) == 'perro' ? 'selected' : '' }}>Perro</option>
                                <option value="gato" {{ old('tipo', $mascota->tipo) == 'gato' ? 'selected' : '' }}>Gato</option>
                                <option value="otro" {{ old('tipo', $mascota->tipo) == 'otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Raza --}}
                        <div class="mb-3">
                            <label for="raza" class="form-label">Raza</label>
                            <input 
                                type="text" 
                                class="form-control @error('raza') is-invalid @enderror" 
                                id="raza" 
                                name="raza" 
                                value="{{ old('raza', $mascota->raza) }}">
                            @error('raza')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Colores --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color_primario" class="form-label">
                                        Color primario <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('color_primario') is-invalid @enderror" 
                                        id="color_primario" 
                                        name="color_primario" 
                                        value="{{ old('color_primario', $mascota->color_primario) }}"
                                        required>
                                    @error('color_primario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color_secundario" class="form-label">Color secundario</label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('color_secundario') is-invalid @enderror" 
                                        id="color_secundario" 
                                        name="color_secundario" 
                                        value="{{ old('color_secundario', $mascota->color_secundario) }}">
                                    @error('color_secundario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Sexo y Tamaño --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sexo" class="form-label">
                                        Sexo <span class="text-danger">*</span>
                                    </label>
                                    <select 
                                        class="form-control @error('sexo') is-invalid @enderror" 
                                        id="sexo" 
                                        name="sexo"
                                        required>
                                        <option value="desconocido" {{ old('sexo', $mascota->sexo) == 'desconocido' ? 'selected' : '' }}>Desconocido</option>
                                        <option value="macho" {{ old('sexo', $mascota->sexo) == 'macho' ? 'selected' : '' }}>Macho</option>
                                        <option value="hembra" {{ old('sexo', $mascota->sexo) == 'hembra' ? 'selected' : '' }}>Hembra</option>
                                    </select>
                                    @error('sexo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tamano" class="form-label">Tamaño</label>
                                    <select 
                                        class="form-control @error('tamano') is-invalid @enderror" 
                                        id="tamano" 
                                        name="tamano">
                                        <option value="">Selecciona tamaño</option>
                                        <option value="pequeño" {{ old('tamano', $mascota->tamano) == 'pequeño' ? 'selected' : '' }}>Pequeño</option>
                                        <option value="mediano" {{ old('tamano', $mascota->tamano) == 'mediano' ? 'selected' : '' }}>Mediano</option>
                                        <option value="grande" {{ old('tamano', $mascota->tamano) == 'grande' ? 'selected' : '' }}>Grande</option>
                                    </select>
                                    @error('tamano')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Edad aproximada --}}
                        <div class="mb-3">
                            <label for="edad_aproximada" class="form-label">Edad aproximada</label>
                            <input 
                                type="text" 
                                class="form-control @error('edad_aproximada') is-invalid @enderror" 
                                id="edad_aproximada" 
                                name="edad_aproximada" 
                                value="{{ old('edad_aproximada', $mascota->edad_aproximada) }}">
                            @error('edad_aproximada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Descripción breve --}}
                        <div class="mb-4">
                            <label for="descripcion" class="form-label">Descripción breve</label>
                            <textarea 
                                class="form-control @error('descripcion') is-invalid @enderror" 
                                id="descripcion" 
                                name="descripcion" 
                                rows="4"
                                maxlength="500">{{ old('descripcion', $mascota->descripcion) }}</textarea>
                            <small class="text-muted">Máximo 500 caracteres</small>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Sección: Información Adicional --}}
                        <div class="mb-4 p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                            <h5 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700;">Información Adicional</h5>
                            
                            {{-- Señas Particulares --}}
                            <div class="mb-3">
                                <label for="senias_particulares" class="form-label">Señas Particulares</label>
                                <textarea 
                                    class="form-control @error('senias_particulares') is-invalid @enderror" 
                                    id="senias_particulares" 
                                    name="senias_particulares" 
                                    rows="3"
                                    placeholder="Marcas únicas, cicatrices, manchas distintivas...">{{ old('senias_particulares', $mascota->senias_particulares) }}</textarea>
                                <small class="text-muted">Describe cualquier característica física distintiva</small>
                                @error('senias_particulares')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Conductas --}}
                            <div class="mb-3">
                                <label for="conductas" class="form-label">Conductas y Comportamiento</label>
                                <textarea 
                                    class="form-control @error('conductas') is-invalid @enderror" 
                                    id="conductas" 
                                    name="conductas" 
                                    rows="3"
                                    placeholder="Comportamiento típico, responde a comandos, miedos, hábitos...">{{ old('conductas', $mascota->conductas) }}</textarea>
                                <small class="text-muted">Información sobre el comportamiento de tu mascota</small>
                                @error('conductas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Historial Clínico --}}
                            <div class="mb-3">
                                <label for="historial_clinico" class="form-label">Historial Clínico</label>
                                <textarea 
                                    class="form-control @error('historial_clinico') is-invalid @enderror" 
                                    id="historial_clinico" 
                                    name="historial_clinico" 
                                    rows="4"
                                    placeholder="Vacunas, condiciones médicas, medicamentos, alergias...">{{ old('historial_clinico', $mascota->historial_clinico) }}</textarea>
                                <small class="text-muted">Información médica importante</small>
                                @error('historial_clinico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Recompensa --}}
                            <div class="mb-0">
                                <label for="recompensa" class="form-label">Recompensa Ofrecida (opcional)</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: var(--pp-honey); color: white; font-weight: 600;">$</span>
                                    <input 
                                        type="number" 
                                        class="form-control @error('recompensa') is-invalid @enderror" 
                                        id="recompensa" 
                                        name="recompensa" 
                                        step="0.01"
                                        min="0"
                                        value="{{ old('recompensa', $mascota->recompensa) }}"
                                        placeholder="0.00">
                                </div>
                                <small class="text-muted">Monto que ofreces como recompensa si tu mascota está perdida</small>
                                @error('recompensa')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('mascotas.show', $mascota) }}" 
                               class="btn flex-fill"
                               style="background-color: var(--pp-clay); color: white; font-weight: 600; border: none; padding: 0.75rem;">
                                Cancelar
                            </a>
                            <button type="submit" class="auth-primary-btn flex-fill" style="flex: 2;">
                                Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script para preview de imagen --}}
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
