<?php

namespace App\Http\Controllers;

use App\Enums\EspecieMascota;
use App\Enums\EstadoMascota;
use App\Enums\SexoMascota;
use App\Http\Requests\MascotaStoreRequest;
use App\Models\FotoMascota;
use App\Models\Mascota;
use App\Models\ReportePerdida;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Image as SpatieImage;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mascotas = Mascota::where('usuario_id', Auth::user()->id)
            ->latest()
            ->get();

        return view('mascotas.index', compact('mascotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mascotas.create', [
            'especies' => EspecieMascota::cases(),
            'sexos' => SexoMascota::cases(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MascotaStoreRequest $request)
    {
        $validated = $request->validated();

        $rutaFoto = $this->procesarFoto($request->file('foto_principal'));

        $mascota = Mascota::create(
            array_merge($validated, [
                'usuario_id' => $request->user()->id,
                'estado_actual' => EstadoMascota::Registrada,
            ])
        );

        FotoMascota::create([
            'mascota_id' => $mascota->id,
            'url_foto' => $rutaFoto,
        ]);

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota registrada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mascota $mascota)
{
    // Permitir si es tu mascota O si está en adopción
    if ($mascota->usuario_id !== Auth::id() && ! $mascota->estaEnAdopcion()) {
        abort(403, 'No autorizado');
    }

    $mascota->load('adopcion', 'usuario', 'fotoPrincipal');

    return view('mascotas.show', compact('mascota'));
}

    /**
     * Guardar una solicitud de adopción
     */
    public function guardarAdopcion(Request $request, $id)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'mensaje' => 'required|string',
        ]);

        // Aquí procesas la solicitud de adopción
        // Por ejemplo: guardar en base de datos, enviar email, etc.

        // Redireccionar con mensaje de éxito
        return redirect()->back()->with('success', 'Solicitud de adopción enviada correctamente');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        return view('mascotas.edit', [
            'mascota' => $mascota,
            'especies' => EspecieMascota::cases(),
            'sexos' => SexoMascota::cases(),
        ]);
    }

    /**
     * Mostrar mapa con todas las mascotas reportadas como perdidas - PÚBLICO
     */
    public function mapaReportes()
    {
        // Obtener todas las mascotas que están perdidas
        $mascotasReportadas = Mascota::where('estado_actual', EstadoMascota::Perdida)
            ->with(['fotoPrincipal', 'reportesPerdidas' => function($query) {
                $query->where('estado', 'activo')->latest();
            }])
            ->get()
            ->filter(function($mascota) {
                // Filtrar las que tienen reporte activo usando el método existente
                return $mascota->reporteActivo() !== null;
            });

        // Preparar los datos para el mapa
        $marcadores = $mascotasReportadas->map(function ($mascota) {
            $reporte = $mascota->reporteActivo(); // Usar el método existente

            if (!$reporte) {
                return null;
            }

            return [
                'id' => $mascota->id,
                'nombre' => $mascota->nombre,
                'especie' => $mascota->especie instanceof \UnitEnum ? $mascota->especie->value : $mascota->especie,
                'raza' => $mascota->raza,
                'color' => $mascota->color_primario,
                'color_secundario' => $mascota->color_secundario,
                'sexo' => $mascota->sexo instanceof \UnitEnum ? $mascota->sexo->value : $mascota->sexo,
                'latitud' => $reporte->latitud,
                'longitud' => $reporte->longitud,
                'fecha_extravio' => $reporte->fecha_extravio ? $reporte->fecha_extravio->format('d/m/Y') : 'No especificada',
                'hora_aproximada' => $reporte->hora_aproximada,
                'descripcion' => $reporte->descripcion,
                'recompensa' => $reporte->recompensa,
                'monto_recompensa' => $reporte->monto_recompensa,
                'lleva_collar' => $reporte->lleva_collar,
                'descripcion_collar' => $reporte->descripcion_collar,
                'foto_url' => $mascota->foto_url, // Usa el accessor que ya tienes
                'contacto_nombre' => $reporte->contacto_nombre,
                'contacto_correo' => $reporte->contacto_correo,
            ];
        })->filter(); // Eliminar valores null

        return view('mascotas.mapa-reportes', [
            'marcadores' => $marcadores->values(),
            'totalMascotas' => $marcadores->count(),
        ]);
    }

    // /**
    //  * Vista rápida (AJAX) - Devuelve JSON para el modal de vista rápida
    //  */
    // public function vistaRapida($id)
    // {
    //     try {
    //         $mascota = Mascota::with(['especie', 'reportesPerdidas' => function($q) {
    //             $q->where('estado', 'activo')->latest();
    //         }])->findOrFail($id);

    //         // Verificar que la mascota tenga un reporte activo
    //         $reporte = $mascota->reportesPerdidas->first();

    //         if (!$reporte) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Esta mascota no tiene un reporte activo de pérdida.'
    //             ], 404);
    //         }

    //         // Formatear la fecha
    //         $fechaPerdido = $reporte->fecha_extravio
    //             ? $reporte->fecha_extravio->format('Y-m-d')
    //             : null;

    //         return response()->json([
    //             'success' => true,
    //             'id' => $mascota->id,
    //             'nombre' => $mascota->nombre,
    //             'especie' => $mascota->especie instanceof \UnitEnum
    //                 ? $mascota->especie->value
    //                 : ($mascota->especie ?? 'No especificada'),
    //             'raza' => $mascota->raza ?? 'No especificada',
    //             'color_primario' => $mascota->color_primario ?? 'No especificado',
    //             'sexo' => $mascota->sexo instanceof \UnitEnum
    //                 ? $mascota->sexo->value
    //                 : ($mascota->sexo ?? 'No especificado'),
    //             'fecha_perdido' => $fechaPerdido,
    //             'descripcion' => $reporte->descripcion,
    //             'calle' => $reporte->calle,
    //             'colonia' => $reporte->colonia,
    //             'estado_rep' => $reporte->estado_rep,
    //             'latitud' => $reporte->latitud,
    //             'longitud' => $reporte->longitud,
    //             'direccion_formateada' => $reporte->direccion_formateada,
    //             'foto_url' => $mascota->foto_url,
    //             'recompensa' => (bool) $reporte->recompensa,
    //             'monto_recompensa' => $reporte->monto_recompensa ?? 0,
    //             'lleva_collar' => (bool) $reporte->lleva_collar,
    //             'descripcion_collar' => $reporte->descripcion_collar,
    //             'contacto_nombre' => $reporte->contacto_nombre,
    //             'contacto_correo' => $reporte->contacto_correo,
    //             'hora_aproximada' => $reporte->hora_aproximada,
    //         ]);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error al cargar los detalles: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Ver detalles públicos de una mascota perdida - PÚBLICO
     */
    public function detallesPublicos(Mascota $mascota)
    {
        // Verificar que la mascota esté perdida usando el método existente
        if (!$mascota->estaPerdida()) {
            abort(404, 'Mascota no encontrada o ya fue recuperada');
        }

        $reporte = $mascota->reporteActivo(); // Usar el método existente

        if (!$reporte) {
            abort(404, 'No hay un reporte activo para esta mascota');
        }

        return view('mascotas.detalles-publicos', [
            'mascota' => $mascota,
            'reporte' => $reporte,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', Rule::enum(EspecieMascota::class)],
            'raza' => ['required', 'string', 'max:100'],
            'color_primario' => ['required', 'string', 'max:80'],
            'color_secundario' => ['nullable', 'string', 'max:200'],
            'sexo' => ['required', Rule::enum(SexoMascota::class)],
            'foto_principal' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('foto_principal')) {
            $rutaFoto = $this->procesarFoto($request->file('foto_principal'));

            $fotoPrincipal = $mascota->fotoPrincipal()->first();

            if ($fotoPrincipal) {
                Storage::disk('public')->delete($fotoPrincipal->url_foto);
                $fotoPrincipal->update(['url_foto' => $rutaFoto]);
            } else {
                FotoMascota::create([
                    'mascota_id' => $mascota->id,
                    'url_foto' => $rutaFoto,
                ]);
            }
        }

        unset($validated['foto_principal']);

        $mascota->update($validated);

        return redirect()->route('mascotas.show', $mascota)
            ->with('success', 'Mascota actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        // Eliminar todas las fotos de la galería del storage
        foreach ($mascota->fotos as $foto) {
            Storage::disk('public')->delete($foto->url_foto);
        }

        $mascota->delete();

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota eliminada exitosamente');
    }

    /**
     * Mostrar formulario para reportar mascota como perdida
     */
    public function formularioReportePerdida(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        // Verificar que la mascota no esté ya reportada públicamente
        if ($mascota->reporteActivo()) {
            return redirect()->route('mascotas.index')
                ->with('error', 'Esta mascota ya fue reportada como perdida');
        }

        return view('mascotas.reportar-perdida', compact('mascota'));
    }

    /**
     * Procesar el reporte de mascota perdida
     */
    public function procesarReportePerdida(Request $request, Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'descripcion' => 'required|string|max:1000',
            'calle' => 'required|string|max:150',
            'colonia' => 'required|string|max:120',
            'estado_rep' => 'required|string|max:120',
            'direccion_formateada' => 'nullable|string|max:255',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'metodo_ubicacion' => ['required', Rule::in(['gps', 'manual'])],
            'precision_metros' => 'nullable|numeric|min:0|max:5000',
            'fecha_extravio' => 'required|date|before_or_equal:today',
            'hora_aproximada' => 'nullable|date_format:H:i',
            'lleva_collar' => 'nullable|in:0,1',
            'descripcion_collar' => 'nullable|string|max:200',
            'recompensa' => 'nullable|in:0,1',
            'monto_recompensa' => 'nullable|numeric|min:0|required_if:recompensa,1',
            'metodo_pago_recomp' => 'nullable|string|max:80',
            'contacto_nombre' => 'required|string|max:200',
            'contacto_correo' => 'required|email|max:255',
            'fotos' => 'required|array|min:3|max:5',
            'fotos.*' => 'image|mimes:jpeg,jpg,png|max:5120',
        ], [
            'fotos.required' => 'Debes subir al menos 3 fotos del lugar donde se extravió.',
            'fotos.min' => 'Debes subir al menos 3 fotos del lugar donde se extravió.',
            'fotos.max' => 'Puedes subir un máximo de 5 fotos.',
            'fotos.*.image' => 'Cada archivo debe ser una imagen válida.',
            'fotos.*.mimes' => 'Las fotos deben ser JPG o PNG.',
            'fotos.*.max' => 'Cada foto no puede superar 5MB.',
            'monto_recompensa.required_if' => 'El monto de la recompensa es obligatorio cuando ofreces recompensa.',
        ]);

        $direccionManual = implode(', ', array_filter([
            $validated['calle'],
            $validated['colonia'],
            $validated['estado_rep'],
        ]));

        // Crear el reporte de pérdida
        $reporte = ReportePerdida::create([
            'mascota_id' => $mascota->id,
            'reportado_por' => Auth::user()->id,
            'descripcion' => $validated['descripcion'],
            'calle' => $validated['calle'],
            'colonia' => $validated['colonia'],
            'estado_rep' => $validated['estado_rep'],
            'direccion_formateada' => $validated['direccion_formateada'] ?? $direccionManual,
            'latitud' => $validated['latitud'],
            'longitud' => $validated['longitud'],
            'metodo_ubicacion' => $validated['metodo_ubicacion'],
            'precision_metros' => $validated['precision_metros'] ?? null,
            'fecha_extravio' => $validated['fecha_extravio'],
            'hora_aproximada' => $validated['hora_aproximada'] ?? null,
            'lleva_collar' => $request->boolean('lleva_collar'),
            'descripcion_collar' => $validated['descripcion_collar'] ?? null,
            'recompensa' => $request->boolean('recompensa'),
            'monto_recompensa' => $validated['monto_recompensa'] ?? null,
            'metodo_pago_recomp' => $validated['metodo_pago_recomp'] ?? null,
            'contacto_nombre' => $validated['contacto_nombre'] ?? null,
            'contacto_correo' => $validated['contacto_correo'],
            'estado' => 'activo',
        ]);

        // Marcar la mascota como perdida
        $mascota->marcarComoPerdida();

        // Procesar y guardar fotos adicionales si existen
        if ($request->hasFile('fotos')) {
            collect($request->file('fotos'))
                ->take(5)
                ->each(function (UploadedFile $foto, int $index) use ($reporte) {
                    $nombreArchivo = 'reporte_'.$reporte->id.'_foto_'.($index + 1).'_'.time().'.'.$foto->getClientOriginalExtension();
                    $rutaFoto = $foto->storeAs('reportes', $nombreArchivo, 'public');

                    $reporte->fotos()->create([
                        'url_foto' => $rutaFoto,
                        'orden' => $index + 1,
                    ]);
                });
        }

        Cache::forget('home:reportes-destacados');

        return redirect()->route('mascotas.index')
            ->with('success', '¡Reporte de pérdida publicado! Tu mascota ahora es visible públicamente.');
    }

    /**
     * Marcar mascota como recuperada
     */
    public function darAdopcion(Mascota $mascota)
    {
        return view('mascotas.adopcion', compact('mascota'));
    }

    public function marcarRecuperada(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        // Verificar que la mascota está perdida
        if (! $mascota->estaPerdida()) {
            return redirect()->route('mascotas.index')
                ->with('error', 'Esta mascota no está reportada como perdida.');
        }

        // Marcar como recuperada
        $mascota->marcarComoEncontrada();

        // Cerrar reporte activo si existe
        $reporteActivo = $mascota->reporteActivo();
        if ($reporteActivo) {
            $reporteActivo->update([
                'estado' => 'encontrado',
                'encontrado_en' => now(),
                'descripcion_resolucion' => 'Mascota recuperada por su dueño',
            ]);
        }

        Cache::forget('home:reportes-destacados');

        return redirect()->route('mascotas.index')
            ->with('success', '¡Excelente noticia! Tu mascota ha sido marcada como recuperada.');
    }

    private function procesarFoto(UploadedFile $archivo): string
    {
        $nombreArchivo = 'mascota_'.uniqid().'.jpg';
        $rutaRelativa = 'mascotas/'.$nombreArchivo;

        Storage::disk('public')->makeDirectory('mascotas');

        SpatieImage::load($archivo->getPathname())
            ->fit(Fit::Contain, 1200, 1200)
            ->background('#ffffff')
            ->format('jpg')
            ->quality(85)
            ->save(Storage::disk('public')->path($rutaRelativa));

        return $rutaRelativa;
    }
}