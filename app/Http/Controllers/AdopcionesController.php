<?php

namespace App\Http\Controllers;

use App\Models\Adopcion;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdopcionesController extends Controller
{
    public function index()
    {
        $adopciones = Adopcion::with('mascota.usuario', 'mascota.fotoPrincipal') // IMPORTANTE
            ->where('estado', 'disponible')
            ->latest()
            ->get();

        return view('adopciones.index', compact('adopciones'));
    }

    public function darAdopcion(Mascota $mascota)
    {
        if ($mascota->usuario_id !== Auth::id()) {
            abort(403);
        }

        return view('mascotas.adopcion', compact('mascota'));
    }

    public function guardarAdopcion(Request $request, Mascota $mascota)
    {
        $request->validate([
            'motivo' => 'required',
            'descripcion' => 'required',
        ]);

        Adopcion::create([
            'mascota_id' => $mascota->id,
            'usuario_id' => Auth::id(),
            'ofrecida_por' => Auth::id(),
            'estado' => 'disponible',
            'motivo' => $request->motivo,
            'descripcion' => $request->descripcion,
            'convive_ninos' => $request->has('convive_ninos'),
            'convive_mascotas' => $request->has('convive_mascotas'),
            'nivel_actividad' => $request->nivel_actividad,
            'ambiente_ideal' => $request->ambiente_ideal,
            'requiere_patio' => $request->has('requiere_patio'),
            'requiere_experiencia' => $request->has('requiere_experiencia'),
            'requisitos_adoptante' => $request->requisitos_adoptante,
            'fecha_entrega' => $request->fecha_entrega,
            'notas_entrega' => $request->notas_entrega,
        ]);

        // Actualizar el estado de la mascota a "En Adopción"
        $mascota->marcarComoEnAdopcion();

        return redirect()->route('adopciones.index')
            ->with('success', 'Mascota publicada en adopción correctamente');
    }

    public function eliminarAdopcion(Mascota $mascota)
    {
        // Verificar que la mascota pertenece al usuario autenticado
        if ($mascota->usuario_id !== Auth::id()) {
            abort(403);
        }

        // Buscar y eliminar el registro de adopción
        Adopcion::where('mascota_id', $mascota->id)->delete();

        // Marcar la mascota como registrada (estado En Casa)
        $mascota->marcarComoRegistrada();

        return redirect()->route('mascotas.index')
            ->with('success', 'Adopción eliminada correctamente. La mascota vuelve a estado En Casa.');
    }
}
