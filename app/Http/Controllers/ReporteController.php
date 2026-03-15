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
            ->where('estado', 'activo')
            // ordenar por la columna real en BD
            ->latest('fecha_extravio')
            ->paginate(12);

        return view('reportes.index', compact('reportes'));
    }

    /**
     * Mostrar detalle completo de un reporte
     */
    public function show(ReportePerdida $reporte)
    {
        // Reporte siempre es público en v2
        $reporte->load(['mascota', 'fotos', 'usuario', 'avistamientos']);

        return view('reportes.show', compact('reporte'));
    }
}