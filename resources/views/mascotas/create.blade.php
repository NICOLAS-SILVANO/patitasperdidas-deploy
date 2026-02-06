@extends('layouts.app')

@section('title', 'Registrar Mascota - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- Card de registro de mascota --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Registra tu Mascota</h1>
                    </div>

                    {{-- Mostrar errores de validación --}}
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

                    {{-- Formulario de registro --}}
                    <form action="{{ route('mascotas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Foto de la mascota --}}
                        <div class="mb-4">
                            <label class="form-label text-center d-block">Foto de tu mascota</label>
                            <div class="d-flex flex-column align-items-center gap-3 mb-3">
                                <img id="fotoPreview" 
                                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='200' viewBox='0 0 400 200'%3E%3Crect fill='%23f6ede3' width='400' height='200'/%3E%3Cpath fill='%238c5b3d' d='M200 70c-11 0-20 9-20 20s9 20 20 20 20-9 20-20-9-20-20-20zm0 70c-27.6 0-50 22.4-50 50h100c0-27.6-22.4-50-50-50z'/%3E%3C/svg%3E" 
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
                            <small class="text-muted">JPG, PNG o WEBP. Máximo 5MB</small>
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
                                value="{{ old('nombre') }}"
                                required
                                placeholder="Ej: Max, Luna, Rocky">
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
                                <option value="perro" {{ old('tipo') == 'perro' ? 'selected' : '' }}>Perro</option>
                                <option value="gato" {{ old('tipo') == 'gato' ? 'selected' : '' }}>Gato</option>
                                <option value="otro" {{ old('tipo') == 'otro' ? 'selected' : '' }}>Otro</option>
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
                                value="{{ old('raza') }}"
                                placeholder="Ej: Labrador, Siamés, Mestizo">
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
                                        value="{{ old('color_primario') }}"
                                        required
                                        placeholder="Ej: Negro, Café">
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
                                        value="{{ old('color_secundario') }}"
                                        placeholder="Ej: Blanco, Dorado">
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
                                        <option value="desconocido" {{ old('sexo', 'desconocido') == 'desconocido' ? 'selected' : '' }}>Desconocido</option>
                                        <option value="macho" {{ old('sexo') == 'macho' ? 'selected' : '' }}>Macho</option>
                                        <option value="hembra" {{ old('sexo') == 'hembra' ? 'selected' : '' }}>Hembra</option>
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
                                        <option value="pequeño" {{ old('tamano') == 'pequeño' ? 'selected' : '' }}>Pequeño</option>
                                        <option value="mediano" {{ old('tamano') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                                        <option value="grande" {{ old('tamano') == 'grande' ? 'selected' : '' }}>Grande</option>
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
                                value="{{ old('edad_aproximada') }}"
                                placeholder="Ej: 2 años, Cachorro, Adulto, Senior">
                            @error('edad_aproximada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Estado inicial: perdida con visible=false (privada hasta que se publique) --}}
                        <input type="hidden" name="estado" value="perdida">
                        <input type="hidden" name="visible" value="0">

                        {{-- Descripción breve --}}
                        <div class="mb-4">
                            <label for="descripcion" class="form-label">Descripción breve</label>
                            <textarea 
                                class="form-control @error('descripcion') is-invalid @enderror" 
                                id="descripcion" 
                                name="descripcion" 
                                rows="4"
                                maxlength="500"
                                placeholder="Describe brevemente a tu mascota (personalidad, señas particulares...)">{{ old('descripcion') }}</textarea>
                            <small class="text-muted">Máximo 500 caracteres</small>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Sección: Información Adicional --}}
                        <div class="mb-4 p-3 rounded" style="background-color: #f8f6f3; border-left: 4px solid var(--pp-caramel);">
                            <h5 class="mb-3" style="color: var(--pp-coffee-dark); font-weight: 700;">Información Adicional (Opcional)</h5>
                            <p class="text-muted small mb-3">Esta información ayudará a identificar mejor a tu mascota en caso de pérdida</p>
                            
                            {{-- Señas Particulares --}}
                            <div class="mb-3">
                                <label for="senias_particulares" class="form-label">Señas Particulares</label>
                                <textarea 
                                    class="form-control @error('senias_particulares') is-invalid @enderror" 
                                    id="senias_particulares" 
                                    name="senias_particulares" 
                                    rows="3"
                                    placeholder="Marcas únicas, cicatrices, manchas distintivas...">{{ old('senias_particulares') }}</textarea>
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
                                    placeholder="Comportamiento típico, responde a comandos, miedos, hábitos...">{{ old('conductas') }}</textarea>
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
                                    placeholder="Vacunas, condiciones médicas, medicamentos, alergias...">{{ old('historial_clinico') }}</textarea>
                                <small class="text-muted">Información médica importante</small>
                                @error('historial_clinico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Recompensa --}}
                            <div class="mb-0">
                                <label for="recompensa" class="form-label">Recompensa Ofrecida</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: var(--pp-honey); color: white; font-weight: 600;">$</span>
                                    <input 
                                        type="number" 
                                        class="form-control @error('recompensa') is-invalid @enderror" 
                                        id="recompensa" 
                                        name="recompensa" 
                                        step="0.01"
                                        min="0"
                                        value="{{ old('recompensa', 0) }}"
                                        placeholder="0.00">
                                </div>
                                <small class="text-muted">Monto que ofrecerías como recompensa en caso de pérdida</small>
                                @error('recompensa')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Botón de submit --}}
                        <button type="submit" class="auth-primary-btn w-100">
                            Registrar Mascota
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
// Preview de imagen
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
