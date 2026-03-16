<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Auditoria;
use App\Models\PerfilComercial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    // ── Dashboard: Perfiles comerciales pendientes ───────────────────────

    public function dashboard(Request $request)
    {
        $usuario = Auth::user();
        $es_super_admin = $usuario->rol?->esSuperAdmin();

        // Estadísticas generales
        $estadisticas = [
            'pendientes' => PerfilComercial::where('estado', 'pendiente')->count(),
            'activos' => PerfilComercial::where('estado', 'activo', 'and', 'verificado', true)->count(),
            'rechazados' => PerfilComercial::where('estado', 'inactivo')->count(),
            'total' => PerfilComercial::count(),
        ];

        // Buscar/filtrar perfiles
        $search = $request->input('search');
        $estado_filtro = $request->input('estado', 'pendiente');

        $query = PerfilComercial::with(['usuario', 'ubicacion', 'verificador']);

        if ($search) {
            $query->where('nombre_negocio', 'like', "%$search%")
                ->orWhereHas('usuario', function ($q) use ($search) {
                    $q->where('correo_electronico', 'like', "%$search%")
                        ->orWhere('nombres', 'like', "%$search%");
                });
        }

        if ($estado_filtro === 'pendiente') {
            $query->where('estado', 'pendiente');
        } elseif ($estado_filtro === 'activos') {
            $query->where('estado', 'activo')->where('verificado', true);
        } elseif ($estado_filtro === 'rechazados') {
            $query->where('estado', 'inactivo');
        } else {
            // 'todos'
        }

        $perfiles = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.dashboard', compact(
            'perfiles',
            'estadisticas',
            'es_super_admin',
            'search',
            'estado_filtro'
        ));
    }

    // ── Ver detalle de solicitud ─────────────────────────────────────────

    public function verSolicitud(PerfilComercial $perfil)
    {
        $usuario = Auth::user();
        $es_super_admin = $usuario->rol?->esSuperAdmin();

        $perfil->load(['usuario', 'ubicacion', 'verificador']);

        return view('admin.solicitud-detalle', compact(
            'perfil',
            'es_super_admin',
        ));
    }

    // ── Aprobar perfil comercial (SOLO SUPERADMIN) ─────────────────────────

    public function aprobar(Request $request, PerfilComercial $perfil)
    {
        $usuario = Auth::user();

        // Validar que sea SuperAdmin
        if (! $usuario->rol?->esSuperAdmin()) {
            abort(403, 'Solo SuperAdmins pueden aprobar perfiles.');
        }

        $perfil->update([
            'estado' => 'activo',
            'verificado' => true,
            'verificado_en' => now(),
            'verificado_por' => $usuario->id,
        ]);

        // Promover el rol del usuario a socio_comercial
        $perfil->usuario->update(['rol' => UserRole::SocioComercial]);

        Auditoria::create([
            'admin_id' => $usuario->id,
            'accion' => 'aprobar',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Perfil comercial aprobado: {$perfil->nombre_negocio}",
            'datos_antes' => ['estado' => 'pendiente', 'verificado' => false],
            'datos_nuevo' => ['estado' => 'activo', 'verificado' => true],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "✓ Perfil \"{$perfil->nombre_negocio}\" aprobado correctamente.");
    }

    // ── Rechazar perfil comercial (SOLO SUPERADMIN) ───────────────────────

    public function rechazar(Request $request, PerfilComercial $perfil)
    {
        $usuario = Auth::user();

        // Validar que sea SuperAdmin
        if (! $usuario->rol?->esSuperAdmin()) {
            abort(403, 'Solo SuperAdmins pueden rechazar perfiles.');
        }

        $validated = $request->validate([
            'motivo' => 'required|string|max:500',
        ]);

        $perfil->update([
            'estado' => 'inactivo',
            'verificado' => false,
        ]);

        Auditoria::create([
            'admin_id' => $usuario->id,
            'accion' => 'rechazar',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Rechazado: {$validated['motivo']}",
            'datos_antes' => ['estado' => 'pendiente'],
            'datos_nuevo' => ['estado' => 'inactivo'],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('warning', "⚠️ Perfil \"{$perfil->nombre_negocio}\" rechazado.");
    }

    // ── Suspender perfil comercial (SOLO SUPERADMIN) ──────────────────────

    public function suspender(Request $request, PerfilComercial $perfil)
    {
        $usuario = Auth::user();

        // Validar que sea SuperAdmin
        if (! $usuario->rol?->esSuperAdmin()) {
            abort(403, 'Solo SuperAdmins pueden suspender perfiles.');
        }

        $validated = $request->validate([
            'motivo' => 'required|string|max:500',
        ]);

        $perfil->update([
            'estado' => 'suspendido',
        ]);

        // Cambiar estado del usuario a suspendido
        $perfil->usuario->update([
            'estado' => 'suspendido',
            'razon_suspension' => $validated['motivo'],
            'suspendido_por' => $usuario->id,
            'suspendido_en' => now(),
        ]);

        Auditoria::create([
            'admin_id' => $usuario->id,
            'accion' => 'suspender',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Suspendido: {$validated['motivo']}",
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('warning', "🚫 Perfil \"{$perfil->nombre_negocio}\" suspendido.");
    }

    // ── Activar perfil comercial (SOLO SUPERADMIN) ─────────────────────────

    public function activar(Request $request, PerfilComercial $perfil)
    {
        $usuario = Auth::user();

        // Validar que sea SuperAdmin
        if (! $usuario->rol?->esSuperAdmin()) {
            abort(403, 'Solo SuperAdmins pueden activar perfiles.');
        }

        $perfil->update([
            'estado' => 'activo',
        ]);

        // Cambiar estado del usuario a activo
        $perfil->usuario->update([
            'estado' => 'activo',
            'razon_suspension' => null,
        ]);

        Auditoria::create([
            'admin_id' => $usuario->id,
            'accion' => 'activar',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Perfil reactivado: {$perfil->nombre_negocio}",
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "✓ Perfil \"{$perfil->nombre_negocio}\" reactivado.");
    }

    // ── Eliminar perfil comercial completamente (SOLO SUPERADMIN) ────────

    public function eliminar(Request $request, PerfilComercial $perfil)
    {
        $usuario = Auth::user();

        // Validar que sea SuperAdmin
        if (! $usuario->rol?->esSuperAdmin()) {
            abort(403, 'Solo SuperAdmins pueden eliminar perfiles.');
        }

        $nombre_negocio = $perfil->nombre_negocio;
        $usuario_id = $perfil->usuario_id;

        // Soft delete del perfil
        $perfil->delete();

        // Eliminar el usuario también
        $perfil->usuario->delete();

        Auditoria::create([
            'admin_id' => $usuario->id,
            'accion' => 'eliminar',
            'entidad' => 'perfiles_comerciales',
            'entidad_id' => $perfil->id,
            'detalle' => "Perfil eliminado: {$nombre_negocio}",
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('danger', "🗑️ Perfil \"{$nombre_negocio}\" eliminado.");
    }
}
