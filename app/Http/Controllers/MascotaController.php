<?php

namespace App\Http\Controllers;

use App\Models\FotoMascota;
use App\Models\Mascota;
use App\Models\ReportePerdida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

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
        return view('mascotas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,ave,conejo,reptil,roedor,otro',
            'raza' => 'nullable|string|max:100',
            'color_primario' => 'required|string|max:50',
            'color_secundario' => 'nullable|string|max:50',
            'sexo' => 'required|in:macho,hembra,desconocido',
            'edad' => 'nullable|in:cachorro,joven,adulto,senior',
            'tamanio' => 'nullable|in:muy_pequenio,pequenio,mediano,grande,muy_grande',
            'fotos' => 'required|array|min:1|max:10',
            'fotos.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'fotos.required' => 'Debes subir al menos 1 foto de tu mascota.',
            'fotos.min' => 'Debes subir al menos 1 foto de tu mascota.',
            'fotos.*.image' => 'Cada archivo debe ser una imagen válida.',
            'fotos.*.mimes' => 'Las fotos deben ser JPG, PNG o WEBP.',
            'fotos.*.max' => 'Cada foto no puede superar 5MB.',
        ]);

        $validated['usuario_id'] = Auth::user()->id;
        $validated['estado_actual'] = 'registrada';

        $manager = new ImageManager(new Driver);

        // Procesar la primera foto para la columna foto_principal (miniatura de índice)
        $archivos = $request->file('fotos');
        $primeraFoto = $archivos[0];
        $nombrePrimero = 'mascota_'.uniqid().'.jpg';

        $imagenProcesada = $manager->read($primeraFoto->getPathname())
            ->cover(800, 400)
            ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));

        Storage::disk('public')->put('mascotas/'.$nombrePrimero, (string) $imagenProcesada);
        $validated['foto_principal'] = 'mascotas/'.$nombrePrimero;

        $mascota = Mascota::create($validated);

        // Guardar todas las fotos en fotos_mascotas
        foreach ($archivos as $index => $archivo) {
            if ($index === 0) {
                // Primera foto ya fue procesada
                $rutaFoto = $validated['foto_principal'];
            } else {
                $nombreArchivo = 'mascota_'.uniqid().'.jpg';
                $imagen = $manager->read($archivo->getPathname())
                    ->cover(800, 600)
                    ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));
                Storage::disk('public')->put('mascotas/'.$nombreArchivo, (string) $imagen);
                $rutaFoto = 'mascotas/'.$nombreArchivo;
            }

            FotoMascota::create([
                'mascota_id' => $mascota->id,
                'url_foto' => $rutaFoto,
                'orden' => $index + 1,
                'es_principal' => $index === 0,
            ]);
        }

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota registrada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id) {
            abort(403, 'No autorizado');
        }

        return view('mascotas.show', compact('mascota'));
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

        return view('mascotas.edit', compact('mascota'));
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
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,ave,conejo,reptil,roedor,otro',
            'raza' => 'nullable|string|max:100',
            'color_primario' => 'required|string|max:50',
            'color_secundario' => 'nullable|string|max:50',
            'sexo' => 'required|in:macho,hembra,desconocido',
            'edad' => 'nullable|in:cachorro,joven,adulto,senior',
            'tamanio' => 'nullable|in:muy_pequenio,pequenio,mediano,grande,muy_grande',
            'fotos_nuevas' => 'nullable|array|max:10',
            'fotos_nuevas.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $manager = new ImageManager(new Driver);

        // Procesar nuevas fotos adicionales si se subieron
        if ($request->hasFile('fotos_nuevas')) {
            $ordenActual = $mascota->fotos()->max('orden') ?? 0;

            foreach ($request->file('fotos_nuevas') as $archivo) {
                $nombreArchivo = 'mascota_'.uniqid().'.jpg';
                $imagen = $manager->read($archivo->getPathname())
                    ->cover(800, 600)
                    ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));
                Storage::disk('public')->put('mascotas/'.$nombreArchivo, (string) $imagen);

                FotoMascota::create([
                    'mascota_id' => $mascota->id,
                    'url_foto' => 'mascotas/'.$nombreArchivo,
                    'orden' => ++$ordenActual,
                    'es_principal' => false,
                ]);
            }
        }

        unset($validated['fotos_nuevas']);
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

        // Eliminar también la foto_principal si existe y no está en fotos_mascotas
        if ($mascota->foto_principal && $mascota->fotos->isEmpty()) {
            Storage::disk('public')->delete($mascota->foto_principal);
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
            'descripcion_zona' => 'required|string|max:255',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'fecha_extravio' => 'required|date|before_or_equal:today',
            'hora_aproximada' => 'nullable|date_format:H:i',
            'circunstancias' => 'nullable|string|max:500',
            'lleva_collar' => 'nullable|in:0,1',
            'descripcion_collar' => 'nullable|string|max:200',
            'radio_busqueda_km' => 'nullable|numeric|min:0',
            'recompensa' => 'in:0,1',
            'monto_recompensa' => 'nullable|numeric|min:0|required_if:recompensa,1',
            'metodo_pago_recomp' => 'nullable|string|max:80',
            'contacto_nombre' => 'nullable|string|max:200',
            'contacto_telefono' => 'required|string|max:20',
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

        // Crear el reporte de pérdida
        $reporte = ReportePerdida::create([
            'mascota_id' => $mascota->id,
            'reportado_por' => Auth::user()->id,
            'descripcion' => $validated['descripcion'],
            'descripcion_zona' => $validated['descripcion_zona'],
            'latitud' => $validated['latitud'],
            'longitud' => $validated['longitud'],
            'fecha_extravio' => $validated['fecha_extravio'],
            'hora_aproximada' => $validated['hora_aproximada'] ?? null,
            'circunstancias' => $validated['circunstancias'] ?? null,
            'radio_busqueda_km' => $validated['radio_busqueda_km'] ?? null,
            'lleva_collar' => $request->boolean('lleva_collar'),
            'descripcion_collar' => $validated['descripcion_collar'] ?? null,
            'recompensa' => $validated['recompensa'],
            'monto_recompensa' => $validated['monto_recompensa'] ?? null,
            'metodo_pago_recomp' => $validated['metodo_pago_recomp'] ?? null,
            'contacto_nombre' => $validated['contacto_nombre'] ?? null,
            'contacto_telefono' => $validated['contacto_telefono'],
            'contacto_correo' => $validated['contacto_correo'],
            'estado' => 'activo',
        ]);

        // Marcar la mascota como perdida
        $mascota->marcarComoPerdida();

        // Procesar y guardar fotos adicionales si existen
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $foto) {
                $nombreArchivo = 'reporte_'.$reporte->id.'_foto_'.($index + 1).'_'.time().'.'.$foto->getClientOriginalExtension();
                $rutaFoto = $foto->storeAs('reportes', $nombreArchivo, 'public');

                $reporte->fotos()->create([
                    'url_foto' => $rutaFoto,
                    'orden' => $index + 1,
                ]);
            }
        }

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

        return redirect()->route('mascotas.index')
            ->with('success', '¡Excelente noticia! Tu mascota ha sido marcada como recuperada.');
    }
}