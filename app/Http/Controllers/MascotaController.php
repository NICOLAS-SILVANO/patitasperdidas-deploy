<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mascotas = Mascota::where('usuario_id', Auth::user()->id_usuario)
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
            'tipo' => 'required|in:perro,gato,otro',
            'raza' => 'nullable|string|max:100',
            'color_primario' => 'required|string|max:50',
            'color_secundario' => 'nullable|string|max:50',
            'sexo' => 'required|in:macho,hembra,desconocido',
            'edad_aproximada' => 'nullable|string|max:50',
            'tamano' => 'nullable|string|max:50',
            'estado' => 'required|in:perdida,encontrada,adoptado,fallecida',
            'estado_caso' => 'nullable|in:inactivo,activo,resuelto,cerrado',
            'visible' => 'nullable|boolean',
            'descripcion' => 'nullable|string|max:1000',
            'historial_clinico' => 'nullable|string',
            'conductas' => 'nullable|string',
            'senias_particulares' => 'nullable|string',
            'recompensa' => 'nullable|numeric|min:0',
            'foto_principal' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB
        ]);

        // Agregar el ID del usuario autenticado
        $validated['usuario_id'] = Auth::user()->id_usuario;
        
        // Procesar la foto si se subió
        if ($request->hasFile('foto_principal')) {
            $imagen = $request->file('foto_principal');
            
            // Crear un nombre único para la imagen
            $nombreArchivo = 'mascota_' . uniqid() . '.jpg';
            
            // Procesar y redimensionar la imagen usando ImageManager
            $manager = new ImageManager(new Driver());
            $imagenProcesada = $manager->read($imagen->getPathname())
                ->cover(800, 400) // Formato rectangular 800x400 (2:1)
                ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));
            
            // Guardar en storage/app/public/mascotas/
            Storage::disk('public')->put('mascotas/' . $nombreArchivo, (string) $imagenProcesada);
            
            $validated['foto_principal'] = 'mascotas/' . $nombreArchivo;
        }

        Mascota::create($validated);

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota registrada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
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
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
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
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'tipo' => 'required|in:perro,gato,otro',
            'raza' => 'nullable|string|max:100',
            'color_primario' => 'required|string|max:50',
            'color_secundario' => 'nullable|string|max:50',
            'sexo' => 'required|in:macho,hembra,desconocido',
            'edad_aproximada' => 'nullable|string|max:50',
            'tamano' => 'nullable|string|max:50',
            'descripcion' => 'nullable|string|max:500',
            'historial_clinico' => 'nullable|string',
            'conductas' => 'nullable|string',
            'senias_particulares' => 'nullable|string',
            'recompensa' => 'nullable|numeric|min:0',
            'foto_principal' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Procesar nueva foto si se subió
        if ($request->hasFile('foto_principal')) {
            // Eliminar foto anterior si existe
            if ($mascota->foto_principal) {
                Storage::disk('public')->delete($mascota->foto_principal);
            }
            
            $imagen = $request->file('foto_principal');
            $nombreArchivo = 'mascota_' . uniqid() . '.jpg';
            
            $manager = new ImageManager(new Driver());
            $imagenProcesada = $manager->read($imagen->getPathname())
                ->cover(800, 400)
                ->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 85));
            
            Storage::disk('public')->put('mascotas/' . $nombreArchivo, (string) $imagenProcesada);
            
            $validated['foto_principal'] = 'mascotas/' . $nombreArchivo;
        }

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
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }
        
        // Eliminar foto si existe
        if ($mascota->foto_principal) {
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
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        // Verificar que la mascota no esté ya reportada públicamente
        if ($mascota->circunstancias) {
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
        if ($mascota->usuario_id !== Auth::user()->id_usuario) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'circunstancias' => 'required|string|max:1000',
            'ultima_ubicacion_conocida' => 'required|string|max:255',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'ciudad' => 'required|string|max:100',
            'estado_provincia' => 'required|string|max:100',
            'fecha_perdida_encontrada' => 'required|date|before_or_equal:today',
            'telefono_contacto' => 'required|string|max:20',
            'email_contacto' => 'required|email|max:255',
        ]);

        // Actualizar la mascota con la información del reporte
        $mascota->update([
            'estado' => 'perdida',
            'visible' => true,
            'circunstancias' => $validated['circunstancias'],
            'ultima_ubicacion_conocida' => $validated['ultima_ubicacion_conocida'],
            'latitud' => $validated['latitud'],
            'longitud' => $validated['longitud'],
            'ciudad' => $validated['ciudad'],
            'estado_provincia' => $validated['estado_provincia'],
            'fecha_perdida_encontrada' => $validated['fecha_perdida_encontrada'],
            'telefono_contacto' => $validated['telefono_contacto'],
            'email_contacto' => $validated['email_contacto'],
        ]);

        return redirect()->route('mascotas.index')
            ->with('success', '¡Reporte de pérdida publicado! Tu mascota ahora es visible públicamente.');
    }
}
