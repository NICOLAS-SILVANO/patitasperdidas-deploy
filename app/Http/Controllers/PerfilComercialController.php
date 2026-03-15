<?php

namespace App\Http\Controllers;

use App\Enums\BusinessType;
use App\Models\Pago;
use App\Models\PerfilComercial;
use App\Models\Suscripcion;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerfilComercialController extends Controller
{
    public const MONTO_MENSUAL = 45.00;

    // ── Paso 1: formulario de solicitud ─────────────────────────────────

    public function index()
    {
        $usuario = Auth::user();

        if ($usuario->perfilComercial) {
            return redirect()->route('comercial.dashboard');
        }

        $tipos = BusinessType::cases();
        $googleMapsApiKey = config('services.google_maps.api_key');

        return view('perfil-comercial.index', compact('usuario', 'tipos', 'googleMapsApiKey'));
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
            'descripcion' => 'required|string|max:1000',
            'rfc' => 'nullable|string|max:20',
            'telefono_negocio' => 'required|string|max:20',
            'correo_negocio' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:20',
            'facebook_negocio' => 'nullable|url|max:500',
            'horarios' => 'required|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,jpg,png|max:4096',
            // Campos de ubicación
            'calle' => 'required|string|max:200',
            'colonia' => 'required|string|max:150',
            'estado_rep' => 'required|string|max:100',
            'referencias' => 'nullable|string|max:500',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'google_place_id' => 'nullable|string|max:300',
            'google_maps_url' => 'nullable|url|max:700',
        ], [
            'tipo_negocio.in' => 'Selecciona un tipo de negocio válido.',
            'estado_rep.required' => 'El estado es obligatorio.',
            'horarios.required' => 'Los horarios de atención son obligatorios.',
            'calle.required' => 'La calle y número son obligatorios.',
            'colonia.required' => 'La colonia es obligatoria.',
            'colonia.required' => 'La colonia es obligatoria.',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('comerciales/logos', 'public');
        }

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('comerciales/banners', 'public');
        }

        // Crear ubicación y perfil en una transacción
        $perfil = DB::transaction(function () use ($usuario, $validated, $logoPath, $bannerPath) {
            // 1. Crear la ubicación primero
            $ubicacion = Ubicacion::create([
                'calle' => $validated['calle'],
                'colonia' => $validated['colonia'],
                'estado_rep' => $validated['estado_rep'],
                'pais' => 'México',
                'referencias' => $validated['referencias'] ?? null,
                'latitud' => $validated['latitud'] ?? null,
                'longitud' => $validated['longitud'] ?? null,
                'google_place_id' => $validated['google_place_id'] ?? null,
                'google_maps_url' => $validated['google_maps_url'] ?? null,
                'fuente_geo' => ($validated['latitud'] && $validated['longitud']) ? 'mapa_manual' : 'texto',
            ]);

            // 2. Crear el perfil comercial con la ubicación
            return PerfilComercial::create([
                'usuario_id' => $usuario->id,
                'nombre_negocio' => $validated['nombre_negocio'],
                'tipo_negocio' => $validated['tipo_negocio'],
                'descripcion' => $validated['descripcion'],
                'rfc' => $validated['rfc'] ?? null,
                'telefono_negocio' => $validated['telefono_negocio'],
                'correo_negocio' => $validated['correo_negocio'],
                'whatsapp' => $validated['whatsapp'],
                'facebook_negocio' => $validated['facebook_negocio'] ?? null,
                'logo' => $logoPath,
                'banner' => $bannerPath,
                'ubicacion_id' => $ubicacion->id,
                'horarios' => $validated['horarios'],
                'estado' => 'pendiente',
                'verificado' => false,
            ]);
        });

        // Actualizar el tipo de usuario a comercial
        $usuario->update(['tipo_usuario' => 'comercial']);

        return redirect()->route('comercial.esperando')
            ->with('success', '¡Solicitud enviada! Tu perfil está siendo revisado por nuestro equipo.');
    }

    // ── AJAX: Obtener ubicación en tiempo real ──────────────────────────

    public function obtenerUbicacion(Request $request)
    {
        $validated = $request->validate([
            'calle' => 'required|string|max:200',
            'colonia' => 'required|string|max:150',
            'estado_rep' => 'required|string|max:100',
        ]);

        // Construir address para Google Places Geocoding
        $address = "{$validated['calle']}, {$validated['colonia']}, {$validated['estado_rep']}, México";

        try {
            // Obtener API Key
            $apiKey = env('GOOGLE_MAPS_API_KEY');
            $encodedAddress = urlencode($address);
            $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$encodedAddress}&key={$apiKey}";

            $response = file_get_contents($url);
            $result = json_decode($response, true);

            if ($result['status'] !== 'OK' || empty($result['results'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la ubicación. Verifica los datos e intenta de nuevo.',
                ], 400);
            }

            $location = $result['results'][0];
            $geometry = $location['geometry'];
            $placeId = $location['place_id'] ?? null;
            $addressComponents = $location['address_components'] ?? [];

            $latitude = $geometry['location']['lat'];
            $longitude = $geometry['location']['lng'];
            $mapsUrl = "https://www.google.com/maps/search/?api=1&query={$latitude},{$longitude}";

            // Intentar obtener información adicional con Place Details
            $placeDetails = null;
            if ($placeId) {
                $detailsUrl = "https://maps.googleapis.com/maps/api/place/details/json?place_id={$placeId}&key={$apiKey}&fields=formatted_phone_number,website,opening_hours";
                $detailsResponse = @file_get_contents($detailsUrl);
                if ($detailsResponse) {
                    $placeDetails = json_decode($detailsResponse, true);
                }
            }

            return response()->json([
                'success' => true,
                'latitud' => $latitude,
                'longitud' => $longitude,
                'google_place_id' => $placeId,
                'google_maps_url' => $mapsUrl,
                'formatted_address' => $location['formatted_address'] ?? $address,
                'address_components' => $addressComponents,
                'telefono' => $placeDetails['result']['formatted_phone_number'] ?? null,
                'website' => $placeDetails['result']['website'] ?? null,
                'horarios' => $placeDetails['result']['opening_hours']['weekday_text'] ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la ubicación: '.$e->getMessage(),
            ], 500);
        }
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
            return redirect()->route('comercial.index');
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
            return redirect()->route('comercial.index');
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
            'tipo_negocio' => 'required|in:'.implode(',', array_column(BusinessType::cases(), 'value')),
            'descripcion' => 'required|string|max:1000',
            'rfc' => 'nullable|string|max:20',
            'telefono_negocio' => 'required|string|max:20',
            'correo_negocio' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:20',
            'facebook_negocio' => 'nullable|url|max:500',
            'horarios' => 'required|string|max:1000',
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
