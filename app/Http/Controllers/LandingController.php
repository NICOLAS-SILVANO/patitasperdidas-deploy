<?php

namespace App\Http\Controllers;

use App\Models\ReportePerdida;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $reportesDestacadosIds = Cache::remember(
            'home:reportes-destacados',
            now()->addHours(8),
            static fn () => ReportePerdida::activos()
                ->inRandomOrder()
                ->limit(3)
                ->pluck('id')
                ->all()
        );

        $reportesDestacados = collect();

        if (! empty($reportesDestacadosIds)) {
            $orderMap = array_flip($reportesDestacadosIds);

            $reportesDestacados = ReportePerdida::with(['mascota', 'fotos'])
                ->whereIn('id', $reportesDestacadosIds)
                ->get()
                ->sortBy(static fn (ReportePerdida $reporte) => $orderMap[$reporte->id] ?? PHP_INT_MAX)
                ->values();
        }

        if ($reportesDestacados->isEmpty()) {
            $reportesDestacados = ReportePerdida::with(['mascota', 'fotos'])
                ->activos()
                ->latest('updated_at')
                ->limit(3)
                ->get();

            if ($reportesDestacados->isNotEmpty()) {
                Cache::put(
                    'home:reportes-destacados',
                    $reportesDestacados->pluck('id')->all(),
                    now()->addHours(8)
                );
            }
        }

        return view('welcome', [
            'reportesDestacados' => $reportesDestacados,
        ]);
    }
}
