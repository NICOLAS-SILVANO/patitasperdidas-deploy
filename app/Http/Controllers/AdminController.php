<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Auditoria;
use App\Models\PerfilComercial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // ── Perfiles comerciales pendientes ──────────────────────────────────

    public function perfilesPendientes()
    {
        $perfiles = PerfilComercial::with(['usuario', 'suscripciones'])
            ->where('estado', 'pendiente')
            ->orWhere(function ($q) {
                $q->where('estado', 'activo')->where('verificado', false);
            })
            ->orderBy('created_at')
            ->paginate(15);

        return view('admin.comerciales.pendientes', compact('perfiles'));
    }

    // ── Aprobar perfil comercial ──────────────────────────────────────────

    public function aprobar(Request $request, PerfilComercial $perfil)
    {
        $admin = Auth::user();

        $perfil->update([
            'estado' => 'activo',
            'verificado' => true,
            'verificado_en' => now(),
            'verificado_por' => $admin->id,
        ]);

        // Promover el rol del usuario a socio_comercial
        $perfil->usuario->update(['rol' => UserRole::SocioComercial]);

        Auditoria::create([
            'admin_id' => $admin->id,
            'accion' => 'verificar',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Perfil comercial aprobado: {$perfil->nombre_negocio}",
            'datos_antes' => ['estado' => 'pendiente', 'verificado' => false],
            'datos_nuevo' => ['estado' => 'activo', 'verificado' => true],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.pendientes')
            ->with('success', "Perfil \"{$perfil->nombre_negocio}\" aprobado correctamente.");
    }

    // ── Rechazar perfil comercial ─────────────────────────────────────────

    public function rechazar(Request $request, PerfilComercial $perfil)
    {
        $validated = $request->validate([
            'motivo' => 'required|string|max:500',
        ]);

        $admin = Auth::user();

        $perfil->update([
            'estado' => 'inactivo',
            'verificado' => false,
        ]);

        Auditoria::create([
            'admin_id' => $admin->id,
            'accion' => 'rechazar',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Rechazado: {$validated['motivo']}",
            'datos_antes' => ['estado' => 'pendiente'],
            'datos_nuevo' => ['estado' => 'inactivo', 'motivo' => $validated['motivo']],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.pendientes')
            ->with('error', "Perfil \"{$perfil->nombre_negocio}\" rechazado.");
    }

    // ── Ver detalle de solicitud ──────────────────────────────────────────

    public function verSolicitud(PerfilComercial $perfil)
    {
        $perfil->load(['usuario', 'suscripciones.pago']);

        return view('admin.comerciales.detalle', compact('perfil'));
    }
}
