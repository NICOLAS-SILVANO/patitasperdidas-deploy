<?php

namespace App\Http\Controllers;

use App\Models\ReportePerdida;

class ReporteController extends Controller
{
    /**
     * Mostrar todos los reportes públicos activos
     */
    public function index()
    {
        $reportes = ReportePerdida::with(['mascota', 'fotos', 'usuario'])
            ->where('es_publico', true)
            ->where('estado', 'activo')
            ->latest('fecha_extravio')
            ->paginate(12);

        return view('reportes.index', compact('reportes'));
    }

    /**
     * Mostrar detalle completo de un reporte
     */
    public function show(ReportePerdida $reporte)
    {
        // Verificar que el reporte es público
        if (! $reporte->es_publico) {
            abort(403, 'Este reporte no es público');
        }

        $reporte->load(['mascota', 'fotos', 'usuario', 'avistamientos']);

        return view('reportes.show', compact('reporte'));
    }
}
