<div id="formulario" class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Cabecera del Formulario --}}
            <div class="solicitud-header">
                <div class="solicitud-header__icon">
                    <i class="bi bi-shop"></i>
                </div>
                <h2 class="solicitud-header__title">Completa tu Solicitud</h2>
                <p class="solicitud-header__subtitle">Proporciona los datos de tu negocio para activar tu perfil comercial</p>
                
                {{-- Pasos --}}
                <div class="solicitud-pasos">
                    <div class="paso-item active">
                        <div class="paso-numero">1</div>
                        <span class="paso-label">Registro</span>
                    </div>
                    <div class="paso-linea"></div>
                    <div class="paso-item">
                        <div class="paso-numero">2</div>
                        <span class="paso-label">Pago</span>
                    </div>
                    <div class="paso-linea"></div>
                    <div class="paso-item">
                        <div class="paso-numero">3</div>
                        <span class="paso-label">Activación</span>
                    </div>
                </div>
            </div>

            <div class="solicitud-card">

                @if($errors->any())
                    <div class="solicitud-alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('comercial.guardar') }}" method="POST" enctype="multipart/form-data" class="solicitud-form">
                    @csrf

                    {{-- Sección: Información Básica --}}
                    <div class="solicitud-seccion">
                        <h3 class="solicitud-seccion__title">
                            <i class="bi bi-info-circle"></i>
                            Información Básica
                        </h3>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="nombre_negocio" class="form-label">
                                Nombre del negocio <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nombre_negocio') is-invalid @enderror"
                                   id="nombre_negocio" name="nombre_negocio"
                                   value="{{ old('nombre_negocio', $usuario->nombres . ' ' . $usuario->apellidos) }}"
                                   required placeholder="Ej: Veterinaria Patitas Felices">
                            <small class="text-muted d-block mt-1">Tu nombre será utilizado por defecto, pero puedes cambiarlo si lo deseas</small>
                            @error('nombre_negocio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="tipo_negocio" class="form-label">
                                Tipo de negocio <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('tipo_negocio') is-invalid @enderror"
                                    id="tipo_negocio" name="tipo_negocio" required>
                                <option value="">Selecciona...</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->value }}"
                                            @selected(old('tipo_negocio') === $tipo->value)>
                                        {{ $tipo->icono() }} {{ $tipo->etiqueta() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_negocio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Descripción --}}
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">
                            Descripción del negocio <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                  id="descripcion" name="descripcion"
                                  rows="3"
                                  required
                                  placeholder="Cuéntanos qué ofreces, tu experiencia, especialidades...">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    </div>
                    {{-- Fin Sección: Información Básica --}}

                    {{-- Sección: Contacto --}}
                    <div class="solicitud-seccion">
                        <h3 class="solicitud-seccion__title">
                            <i class="bi bi-telephone"></i>
                            Información de Contacto
                        </h3>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefono_negocio" class="form-label">
                                Teléfono del negocio <span class="text-danger">*</span>
                            </label>
                            <input type="tel"
                                   class="form-control @error('telefono_negocio') is-invalid @enderror"
                                   id="telefono_negocio" name="telefono_negocio"
                                   value="{{ old('telefono_negocio', $usuario->telefono ?? '') }}"
                                   required placeholder="+52 81 1234 5678">
                            @error('telefono_negocio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="whatsapp" class="form-label">
                                WhatsApp <span class="text-danger">*</span>
                            </label>
                            <input type="tel"
                                   class="form-control @error('whatsapp') is-invalid @enderror"
                                   id="whatsapp" name="whatsapp"
                                   value="{{ old('whatsapp', $usuario->telefono ?? '') }}"
                                   required placeholder="+52 81 1234 5678">
                            @error('whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="correo_negocio" class="form-label">
                                Correo del negocio <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   class="form-control @error('correo_negocio') is-invalid @enderror"
                                   id="correo_negocio" name="correo_negocio"
                                   value="{{ old('correo_negocio', $usuario->correo_electronico ?? '') }}"
                                   required placeholder="contacto@minegocio.com">
                            @error('correo_negocio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="facebook_negocio" class="form-label">
                                Facebook
                            </label>
                            <input type="url"
                                   class="form-control @error('facebook_negocio') is-invalid @enderror"
                                   id="facebook_negocio" name="facebook_negocio"
                                   value="{{ old('facebook_negocio') }}"
                                   placeholder="https://www.facebook.com/...">
                            @error('facebook_negocio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- RFC --}}
                    <div class="mb-3">
                        <label for="rfc" class="form-label">RFC <small class="text-muted">(opcional)</small></label>
                        <input type="text"
                               class="form-control @error('rfc') is-invalid @enderror"
                               id="rfc" name="rfc"
                               value="{{ old('rfc') }}"
                               maxlength="20" placeholder="XAXX010101000">
                        @error('rfc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    </div>
                    {{-- Fin Sección: Contacto --}}

                    {{-- Sección: Ubicación y Google Maps --}}
                    <div class="solicitud-seccion">
                        <h3 class="solicitud-seccion__title">
                            <i class="bi bi-geo-alt"></i>
                            Ubicación del Negocio
                        </h3>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="calle" class="form-label">
                                Calle y número <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('calle') is-invalid @enderror"
                                   id="calle" name="calle"
                                   value="{{ old('calle') }}"
                                   required placeholder="Ej: Av. Constitución 123">
                            @error('calle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="colonia" class="form-label">
                                Colonia <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('colonia') is-invalid @enderror"
                                   id="colonia" name="colonia"
                                   value="{{ old('colonia') }}"
                                   required placeholder="Ej: Centro">
                            @error('colonia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="estado_rep" class="form-label">
                                Estado <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('estado_rep') is-invalid @enderror"
                                   id="estado_rep" name="estado_rep"
                                   value="{{ old('estado_rep') }}"
                                   required placeholder="Ej: Nuevo León">
                            @error('estado_rep')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Referencias --}}
                    <div class="mb-3">
                        <label for="referencias" class="form-label">Referencias de ubicación</label>
                        <textarea class="form-control @error('referencias') is-invalid @enderror"
                                  id="referencias" name="referencias"
                                  rows="2"
                                  placeholder="Ej: Frente a la plaza principal, junto a farmacia Guadalajara">{{ old('referencias') }}</textarea>
                        @error('referencias')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Google Maps - Mapa interactivo --}}
                    <div class="google-maps-container mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label mb-0">
                                <i class="bi bi-map"></i>
                                Ubicación en Google Maps
                            </label>
                            <button type="button" id="btnObtenerUbicacion" class="btn btn-sm" data-url="{{ route('comercial.obtener-ubicacion') }}" style="background: var(--pp-primary); color: white; border: none; font-weight: 600;">
                                <i class="bi bi-geo"></i>
                                Obtener Ubicación
                            </button>
                        </div>
                        <div id="mapContainer" style="width: 100%; height: 400px; border-radius: 8px; border: 1px solid #ddd;"></div>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle"></i>
                            Completa los campos de dirección y haz click en "Obtener Ubicación", o haz click en el mapa para seleccionar manualmente
                        </small>
                        <div id="ubicacionStatus" class="mt-2"></div>
                        <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud') }}">
                        <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud') }}">
                        <input type="hidden" id="google_place_id" name="google_place_id" value="{{ old('google_place_id') }}">
                        <input type="hidden" id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url') }}">
                    </div>

                    </div>
                    {{-- Fin Sección: Ubicación --}}

                    {{-- Sección: Horarios --}}
                    <div class="solicitud-seccion">
                        <h3 class="solicitud-seccion__title">
                            <i class="bi bi-clock"></i>
                            Horarios de Atención
                        </h3>

                        <div class="mb-3">
                            <label for="horarios" class="form-label">
                                Horarios <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('horarios') is-invalid @enderror"
                                      id="horarios" name="horarios"
                                      rows="4"
                                      required
                                      placeholder="Formato sugerido:&#10;Lunes a viernes: 9:00 AM - 6:00 PM&#10;Sábado: 10:00 AM - 2:00 PM&#10;Domingo: Cerrado">{{ old('horarios') }}</textarea>
                            <small class="text-muted d-block mt-1">Especifica los horarios en que atiendes a tus clientes</small>
                            @error('horarios')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    {{-- Fin Sección: Horarios --}}

                    {{-- Sección: Imagen --}}
                    <div class="solicitud-seccion">
                        <h3 class="solicitud-seccion__title">
                            <i class="bi bi-image"></i>
                            Imagen del Negocio
                        </h3>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="logo" class="form-label">Logo <small class="text-muted">JPG/PNG máx. 2MB</small></label>
                            <input type="file"
                                   class="form-control @error('logo') is-invalid @enderror"
                                   id="logo" name="logo"
                                   accept="image/jpeg,image/jpg,image/png">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="banner" class="form-label">Banner <small class="text-muted">JPG/PNG máx. 4MB</small></label>
                            <input type="file"
                                   class="form-control @error('banner') is-invalid @enderror"
                                   id="banner" name="banner"
                                   accept="image/jpeg,image/jpg,image/png">
                            @error('banner')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    </div>
                    {{-- Fin Sección: Imagen --}}

                    {{-- Botones de acción --}}
                    <div class="solicitud-actions">
                        <a href="{{ route('inicio') }}" class="btn-solicitud btn-solicitud--secondary">
                            <i class="bi bi-arrow-left"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn-solicitud btn-solicitud--primary">
                            <span>Continuar al Pago</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
