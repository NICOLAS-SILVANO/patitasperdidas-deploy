<?php

namespace App\Http\Controllers;

use App\Enums\BusinessType;
use App\Models\Pago;
use App\Models\PerfilComercial;
use App\Models\Suscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerfilComercialController extends Controller
{
    public const MONTO_MENSUAL = 45.00;

    // ── Paso 1: formulario de solicitud ─────────────────────────────────

    public function formulario()
    {
        $usuario = Auth::user();

        if ($usuario->perfilComercial) {
            return redirect()->route('comercial.dashboard');
        }

        $tipos = BusinessType::cases();

        return view('perfil-comercial.solicitud', compact('usuario', 'tipos'));
    }

    public function guardar(Request $request)
    {
        $usuario = Auth::user();

        if ($usuario->perfilComercial) {
            return redirect()->route('comercial.dashboard');
        }

        $validated = $request->validate([
            'nombre_negocio' => 'required|string|max:200',
            'tipo_negocio' => 'required|in:'.implode(',', array_column(BusinessType::cases(), 'value')),
            'descripcion' => 'nullable|string|max:1000',
            'eslogan' => 'nullable|string|max:300',
            'rfc' => 'nullable|string|max:20',
            'telefono_negocio' => 'required|string|max:20',
            'correo_negocio' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'sitio_web' => 'nullable|url|max:500',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,jpg,png|max:4096',
        ], [
            'tipo_negocio.in' => 'Selecciona un tipo de negocio válido.',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('comerciales/logos', 'public');
        }

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('comerciales/banners', 'public');
        }

        $perfil = PerfilComercial::create([
            'usuario_id' => $usuario->id,
            'nombre_negocio' => $validated['nombre_negocio'],
            'tipo_negocio' => $validated['tipo_negocio'],
            'descripcion' => $validated['descripcion'] ?? null,
            'eslogan' => $validated['eslogan'] ?? null,
            'rfc' => $validated['rfc'] ?? null,
            'telefono_negocio' => $validated['telefono_negocio'],
            'correo_negocio' => $validated['correo_negocio'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'sitio_web' => $validated['sitio_web'] ?? null,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'estado' => 'pendiente',
            'verificado' => false,
        ]);

        return redirect()->route('comercial.pago', $perfil);
    }

    // ── Paso 2: instrucciones de pago ────────────────────────────────────

    public function mostrarPago(PerfilComercial $perfil)
    {
        if ($perfil->usuario_id !== Auth::id()) {
            abort(403);
        }

        if ($perfil->suscripcionActiva()) {
            return redirect()->route('comercial.dashboard');
        }

        $referencia = 'PP-'.strtoupper(Str::random(8));
        session(['referencia_pago' => $referencia]);

        return view('perfil-comercial.pago', [
            'perfil' => $perfil,
            'monto' => self::MONTO_MENSUAL,
            'referencia' => $referencia,
        ]);
    }

    public function procesarPago(Request $request, PerfilComercial $perfil)
    {
        if ($perfil->usuario_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'metodo_pago' => 'required|in:transferencia,oxxo',
            'comprobante' => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:4096',
        ]);

        DB::transaction(function () use ($request, $perfil, $validated) {
            $rutaComprobante = null;
            if ($request->hasFile('comprobante')) {
                $rutaComprobante = $request->file('comprobante')->store('comerciales/comprobantes', 'public');
            }

            $referencia = session('referencia_pago', 'PP-'.strtoupper(Str::random(8)));

            $pago = Pago::create([
                'usuario_id' => Auth::id(),
                'tipo' => 'suscripcion',
                'monto' => self::MONTO_MENSUAL,
                'moneda' => 'MXN',
                'metodo_pago' => $validated['metodo_pago'],
                'referencia_externa' => $referencia,
                'proveedor_pago' => 'manual',
                'respuesta_proveedor' => $rutaComprobante ? ['comprobante' => $rutaComprobante] : null,
                'estado' => 'pendiente',
                'ip_pago' => request()->ip(),
            ]);

            Suscripcion::create([
                'perfil_comercial_id' => $perfil->id,
                'pago_id' => $pago->id,
                'monto' => self::MONTO_MENSUAL,
                'periodo_inicio' => today(),
                'periodo_fin' => today()->addDays(30),
                'estado' => 'activa',
                'renovacion_auto' => false,
            ]);
        });

        session()->forget('referencia_pago');

        return redirect()->route('comercial.esperando')
            ->with('success', '¡Comprobante enviado! Tu solicitud está siendo revisada por nuestro equipo.');
    }

    // ── Estado de espera ─────────────────────────────────────────────────

    public function esperando()
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfilComercial;

        if (! $perfil) {
            return redirect()->route('comercial.formulario');
        }

        if ($perfil->verificado && $perfil->estado === 'activo') {
            return redirect()->route('comercial.dashboard');
        }

        return view('perfil-comercial.esperando', compact('perfil'));
    }

    // ── Dashboard del socio comercial ────────────────────────────────────

    public function dashboard()
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfilComercial;

        if (! $perfil || $perfil->estado !== 'activo') {
            return redirect()->route('comercial.esperando');
        }

        $suscripcion = $perfil->suscripcionActiva();
        $productos = $perfil->productos()->withTrashed(false)->orderByDesc('created_at')->take(5)->get();
        $servicios = $perfil->servicios()->withTrashed(false)->orderByDesc('created_at')->take(5)->get();

        return view('perfil-comercial.dashboard', compact(
            'usuario', 'perfil', 'suscripcion', 'productos', 'servicios'
        ));
    }

    // ── Editar perfil comercial ──────────────────────────────────────────

    public function editar()
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfilComercial;

        if (! $perfil) {
            return redirect()->route('comercial.formulario');
        }

        $tipos = BusinessType::cases();

        return view('perfil-comercial.editar', compact('perfil', 'tipos'));
    }

    public function actualizar(Request $request)
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfilComercial;

        if (! $perfil) {
            abort(404);
        }

        $validated = $request->validate([
            'nombre_negocio' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:1000',
            'eslogan' => 'nullable|string|max:300',
            'rfc' => 'nullable|string|max:20',
            'telefono_negocio' => 'required|string|max:20',
            'correo_negocio' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'sitio_web' => 'nullable|url|max:500',
            'facebook_negocio' => 'nullable|string|max:300',
            'instagram_negocio' => 'nullable|string|max:300',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,jpg,png|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('comerciales/logos', 'public');
        } else {
            unset($validated['logo']);
        }

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('comerciales/banners', 'public');
        } else {
            unset($validated['banner']);
        }

        $perfil->update($validated);

        return redirect()->route('comercial.dashboard')
            ->with('success', 'Perfil comercial actualizado correctamente.');
    }
}
