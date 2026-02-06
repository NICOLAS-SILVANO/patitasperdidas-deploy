# Sistema de Pagos y Facturación - PatitasPerdidas

**Documento de Referencia Técnica**  
**Fecha:** 6 de febrero de 2026  
**Status:** Planificación - Para implementación futura

---

## 📋 Índice

1. [Modelo de Negocio y Comisiones](#modelo-de-negocio)
2. [Facturación Electrónica (CFDI)](#facturación-electrónica)
3. [Seguridad y Procesamiento de Pagos](#seguridad-de-pagos)
4. [Proveedores y Costos](#proveedores-y-costos)
5. [Roadmap de Implementación](#roadmap)
6. [Stack Tecnológico Recomendado](#stack-tecnológico)

---

## 🎯 Modelo de Negocio y Comisiones {#modelo-de-negocio}

### Tipos de Transacciones

#### 1. Donaciones al Sitio
```
Usuario dona → $200
PatitasPerdidas recibe → $200 (100%)
Comisión → $0
```
- **Comisión:** 0% (sin costo para donante)
- **Propósito:** Financiamiento plataforma
- **Facturación:** PatitasPerdidas emite factura como ingreso

#### 2. Recompensas por Mascotas
```
Dueño ofrece → $1,000
Comisión PatitasPerdidas (8%) → $80
Persona que encontró recibe → $920
```
- **Comisión:** 8% del monto total
- **Modelo:** Comisión INCLUIDA (vendedor asume costo)
- **Retención:** 7 días hábiles para disputas
- **Facturación:** PatitasPerdidas factura $80 de comisión

#### 3. Venta de Productos
```
Comprador paga → $500
Comisión PatitasPerdidas (12%) → $60
Empresa vendedora recibe → $440
```
- **Comisión:** 12% del monto total
- **Modelo:** Marketplace estilo MercadoLibre
- **Facturación:** Empresa factura al comprador, PatitasPerdidas factura comisión a empresa

#### 4. Servicios Contratados
```
Usuario paga → $800
Comisión PatitasPerdidas (10%) → $80
Empresa prestadora recibe → $720
```
- **Comisión:** 10% del monto total
- **Ejemplos:** Veterinaria, adiestramiento, hospedaje
- **Facturación:** Similar a productos

### Manejo de Fees de Stripe

**Stripe cobra:** 2.9% + $0.30 USD por transacción

**Opciones de implementación:**

**Opción A - Vendedor absorbe todo** (Recomendada ⭐)
```php
// Producto $500
$precioTotal = 500;
$stripeFee = ($precioTotal * 0.029) + 10; // $24.50
$comisionPlataforma = $precioTotal * 0.12; // $60
$montoVendedor = $precioTotal - $stripeFee - $comisionPlataforma; // $415.50

// Vendedor recibe: $415.50
// Plataforma retiene: $60
// Stripe cobra: $24.50
```

**Opción B - Plataforma absorbe Stripe fee**
```php
// Plataforma paga Stripe de su comisión
$comisionNeta = $comisionPlataforma - $stripeFee;
$montoVendedor = $precioTotal - $comisionPlataforma; // $440

// Vendedor recibe: $440
// Plataforma retiene: $35.50 neto
// Stripe cobra: $24.50
```

**Opción C - Cliente paga Stripe fee adicional**
```php
// Cliente paga costo de procesamiento
$stripeFee = ($precioTotal * 0.029) + 10;
$precioFinal = $precioTotal + $stripeFee; // $524.50

// Cliente paga: $524.50
// Vendedor recibe: $440
// Plataforma retiene: $60
// Stripe cobra: $24.50
```

---

## 📄 Facturación Electrónica (CFDI) {#facturación-electrónica}

### ¿Cuándo Facturar?

**✅ OBLIGATORIO facturar:**
- Comisiones retenidas por la plataforma
- Cuando el cliente lo solicita (derecho del consumidor)
- Transacciones comerciales > $2,000 MXN (recomendado)

**❌ NO obligatorio:**
- Donaciones entre usuarios (P2P)
- Servicios gratuitos
- Transferencias no comerciales

**💡 Estrategia recomendada:**
- Recibo simple para todos (siempre)
- Factura solo si la solicitan
- Factura disponible hasta 30 días después de la compra

### Proveedores de Facturación (PAC)

#### Facturapi (Recomendado para inicio)

**Plan FREE:**
```
Costo: $0/mes
Facturas incluidas: 20
Facturas adicionales: $1.50 c/u
API: ✅ Completa
Sandbox: ✅ Ilimitado
Soporte: Comunidad
Usuarios: 1
```

**Plan PRO:**
```
Costo: $499/mes
Facturas incluidas: 100
Facturas adicionales: $1.50 c/u
API: ✅ Completa
Soporte: Email 24h
Usuarios: 3
```

**Plan ENTERPRISE:**
```
Costo: $1,499/mes
Facturas incluidas: 500
Facturas adicionales: $1 c/u
API: ✅ Completa
Soporte: Prioritario
Usuarios: Ilimitados
```

🔗 https://www.facturapi.io

#### SW Sapien (Para volumen alto)

```
Plan Corporativo: ~$500-800/mes
Timbres: Ilimitados o muy bajo costo
Ideal para: 500+ facturas/mes
Cotización: Personalizada por volumen
```

🔗 https://sw.com.mx

#### Comparativa por Volumen

| Facturas/Mes | Facturapi FREE | Facturapi Pro | SW Sapien | Recomendación |
|--------------|----------------|---------------|-----------|---------------|
| 0-20 | **$0** | $499 | $500 | Facturapi FREE ⭐ |
| 21-100 | $120 | **$499** | $500 | Facturapi Pro ⭐ |
| 101-500 | $720 | **$1,099** | $700 | SW Sapien ⭐ |
| 501-1,000 | $1,470 | $1,849 | **$1,000** | SW Sapien ⭐ |
| 1,000+ | $7,470 | $7,499 | **$2,000** | SW/Finkok ⭐ |

### Implementación con Facturapi

```bash
# Instalación
composer require facturapi/facturapi-php
```

```php
// .env
FACTURAPI_KEY=tu_api_key
FACTURAPI_SECRET=tu_secret_key

// config/services.php
'facturapi' => [
    'key' => env('FACTURAPI_KEY'),
    'secret' => env('FACTURAPI_SECRET'),
],

// app/Services/FacturacionService.php
namespace App\Services;

use Facturapi\Facturapi;

class FacturacionService 
{
    protected $facturapi;
    
    public function __construct()
    {
        $this->facturapi = new Facturapi(config('services.facturapi.key'));
    }
    
    public function emitirFactura($transaccion, $datosCliente)
    {
        try {
            $factura = $this->facturapi->Invoices->create([
                'customer' => [
                    'legal_name' => $datosCliente['razon_social'],
                    'tax_id' => $datosCliente['rfc'],
                    'email' => $datosCliente['email'],
                    'tax_system' => '601', // General de Ley Personas Morales
                    'address' => [
                        'zip' => $datosCliente['cp']
                    ]
                ],
                'items' => [
                    [
                        'product' => [
                            'description' => $transaccion->descripcion,
                            'product_key' => '84111506', // Servicios de intermediación
                            'price' => $transaccion->monto,
                            'sku' => $transaccion->id
                        ],
                        'quantity' => 1
                    ]
                ],
                'payment_form' => '04', // Tarjeta de crédito
                'use' => 'G03' // Gastos en general
            ]);
            
            // Enviar por email
            Mail::to($datosCliente['email'])->send(
                new FacturaEmitida($factura)
            );
            
            return $factura;
            
        } catch (\Exception $e) {
            Log::error('Error al emitir factura: ' . $e->getMessage());
            throw $e;
        }
    }
    
    public function cancelarFactura($facturaId, $motivo)
    {
        return $this->facturapi->Invoices->cancel($facturaId, [
            'motive' => '02', // Comprobante emitido con errores con relación
        ]);
    }
}
```

### Requisitos para Facturar

**Certificado Digital (CSD):**
1. Obtener FIEL del SAT (sat.gob.mx)
2. Descargar archivos .cer y .key
3. Subir al PAC (Facturapi/SW)

**Datos del cliente requeridos:**
- RFC (13 caracteres)
- Razón social o nombre fiscal
- Código postal
- Régimen fiscal
- Uso de CFDI
- Email para envío

**Conservación legal:**
- Facturas: 5 años mínimo
- Registros contables: 5 años
- Obligatorio por Código Fiscal de la Federación

---

## 🔐 Seguridad y Procesamiento de Pagos {#seguridad-de-pagos}

### 1. SSL/TLS (Encriptación HTTPS)

**¿Qué hace?** Cifra toda comunicación navegador ↔ servidor

**Implementación:**

```bash
# Opción 1: Let's Encrypt (GRATIS - Recomendado)
sudo apt install certbot
sudo certbot --nginx
# Auto-renovación cada 90 días

# Opción 2: Cloudflare SSL (GRATIS)
# Registrar dominio en Cloudflare
# Activar SSL en panel
```

**Laravel config:**
```php
// .env
APP_URL=https://patitasperdidas.com
SESSION_SECURE_COOKIE=true

// config/session.php
'secure' => env('SESSION_SECURE_COOKIE', true),
'same_site' => 'strict',
'http_only' => true,
```

**Verificación:**
```php
// Forzar HTTPS en producción
// app/Providers/AppServiceProvider.php
public function boot()
{
    if ($this->app->environment('production')) {
        URL::forceScheme('https');
    }
}
```

**Dificultad:** ⭐☆☆☆☆ (5-10 minutos)  
**Costo:** $0 (Let's Encrypt o Cloudflare)

---

### 2. Stripe + Laravel Cashier (3D Secure)

**¿Qué hace?** Verifica identidad del tarjetahabiente vía SMS/app banco

**Instalación:**
```bash
composer require laravel/cashier
php artisan vendor:publish --tag="cashier-migrations"
php artisan migrate
```

**Configuración:**
```php
// .env
STRIPE_KEY=pk_test_tu_key
STRIPE_SECRET=sk_test_tu_secret
STRIPE_WEBHOOK_SECRET=whsec_tu_webhook_secret

// app/Models/Usuario.php
use Laravel\Cashier\Billable;

class Usuario extends Authenticatable
{
    use Billable;
}
```

**Controller:**
```php
// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();
        
        try {
            // Stripe maneja 3D Secure automáticamente
            $payment = $user->charge(
                $request->amount,
                $request->payment_method,
                [
                    'return_url' => route('payment.confirm'),
                    'description' => 'Comisión PatitasPerdidas',
                    'metadata' => [
                        'transaction_id' => $request->transaction_id,
                    ]
                ]
            );
            
            return response()->json([
                'success' => true,
                'payment' => $payment
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 422);
        }
    }
}
```

**Frontend (Blade + Stripe.js):**
```html
<!-- resources/views/payment/checkout.blade.php -->
<script src="https://js.stripe.com/v3/"></script>

<form id="payment-form">
    <div id="card-element"></div>
    <button type="submit">Pagar ${{ $amount }}</button>
    <div id="payment-message"></div>
</form>

<script>
const stripe = Stripe('{{ config("cashier.key") }}');
const elements = stripe.elements();
const cardElement = elements.create('card', {
    style: {
        base: {
            fontSize: '16px',
            color: '#32325d',
        }
    }
});
cardElement.mount('#card-element');

document.getElementById('payment-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Crear Payment Method
    const {error, paymentMethod} = await stripe.createPaymentMethod({
        type: 'card',
        card: cardElement,
    });
    
    if (error) {
        document.getElementById('payment-message').textContent = error.message;
        return;
    }
    
    // Enviar a backend
    const response = await fetch('/payment', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            payment_method: paymentMethod.id,
            amount: {{ $amount }},
            transaction_id: '{{ $transaction->id }}'
        })
    });
    
    const result = await response.json();
    
    if (result.success) {
        window.location.href = '/payment/success';
    } else {
        document.getElementById('payment-message').textContent = result.error;
    }
});
</script>
```

**Webhooks (importante para producción):**
```php
// routes/web.php
Route::post(
    'stripe/webhook',
    [WebhookController::class, 'handleWebhook']
)->name('cashier.webhook');

// app/Http/Controllers/WebhookController.php
namespace App\Http\Controllers;

use Laravel\Cashier\Http\Controllers\WebhookController as CashierController;

class WebhookController extends CashierController
{
    public function handlePaymentIntentSucceeded($payload)
    {
        // Pago exitoso
        $transaction = Transaction::where('stripe_id', $payload['id'])->first();
        $transaction->markAsPaid();
    }
    
    public function handlePaymentIntentPaymentFailed($payload)
    {
        // Pago fallido
        $transaction = Transaction::where('stripe_id', $payload['id'])->first();
        $transaction->markAsFailed();
    }
}
```

**Dificultad:** ⭐⭐☆☆☆ (1-2 horas)  
**Costo:** Solo fees Stripe (2.9% + $0.30 por transacción)

---

### 3. Detección de Fraude

#### Nivel 1: Stripe Radar (Automático - GRATIS)

**Activación:**
1. Dashboard de Stripe → Radar
2. Activar reglas predeterminadas
3. Stripe automáticamente:
   - Bloquea tarjetas robadas
   - Detecta patrones sospechosos
   - Asigna score de riesgo 0-100

**Sin código adicional** - Stripe lo hace todo.

**Dificultad:** ⭐☆☆☆☆ (2 minutos)  
**Costo:** $0 (incluido con Stripe)

---

#### Nivel 2: Validaciones Laravel (Custom)

```php
// app/Http/Middleware/FraudCheck.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;

class FraudCheck
{
    public function handle($request, Closure $next)
    {
        $ip = $request->ip();
        $email = $request->email;
        
        // 1. Rate Limiting (3 intentos por minuto)
        $key = 'payment:' . $ip;
        
        if (RateLimiter::tooManyAttempts($key, 3)) {
            Log::warning('Rate limit exceeded', [
                'ip' => $ip,
                'email' => $email
            ]);
            
            return response()->json([
                'error' => 'Demasiados intentos. Intente en 10 minutos.'
            ], 429);
        }
        
        RateLimiter::hit($key, 600); // 10 minutos
        
        // 2. Validar emails desechables
        $disposableDomains = [
            'tempmail.com', '10minutemail.com', 'guerrillamail.com',
            'mailinator.com', 'throwaway.email'
        ];
        
        $emailDomain = explode('@', $email)[1] ?? '';
        
        if (in_array($emailDomain, $disposableDomains)) {
            Log::warning('Disposable email detected', [
                'email' => $email,
                'ip' => $ip
            ]);
            
            return response()->json([
                'error' => 'Por favor use un email válido.'
            ], 403);
        }
        
        // 3. Verificar múltiples pagos mismo usuario
        $recentPayments = Payment::where('user_id', auth()->id())
            ->where('created_at', '>', now()->subMinutes(5))
            ->count();
            
        if ($recentPayments >= 3) {
            Log::warning('Multiple payments detected', [
                'user_id' => auth()->id(),
                'count' => $recentPayments
            ]);
            
            // Enviar a revisión manual
            return response()->json([
                'error' => 'Transacción en revisión. Contacte soporte.'
            ], 422);
        }
        
        return $next($request);
    }
}

// routes/web.php
Route::post('/payment', [PaymentController::class, 'store'])
    ->middleware(['auth', FraudCheck::class]);
```

**Paquetes útiles:**
```bash
# Geolocalización IP
composer require stevebauman/location

# Google reCAPTCHA
composer require arcanedev/no-captcha

# Validación de tarjetas
composer require stripe/stripe-php
```

**Ejemplo de uso:**
```php
use Stevebauman\Location\Facades\Location;

// Verificar país de IP vs país de tarjeta
$position = Location::get($request->ip());
$ipCountry = $position->countryCode ?? 'Unknown';

$cardCountry = $request->payment_method->card->country ?? 'Unknown';

if ($ipCountry !== $cardCountry && $ipCountry !== 'Unknown') {
    Log::warning('Country mismatch', [
        'ip_country' => $ipCountry,
        'card_country' => $cardCountry
    ]);
    // Señal de alerta - posible fraude
}
```

**Dificultad:** ⭐⭐⭐☆☆ (2-4 horas)  
**Costo:** $0

---

### Resumen de Seguridad

| Medida | Propósito | Dificultad | Tiempo | Costo |
|--------|-----------|------------|--------|-------|
| **SSL/TLS** | Cifrar comunicación | ⭐☆☆☆☆ | 10 min | $0 |
| **3D Secure** | Verificar tarjetahabiente | ⭐⭐☆☆☆ | 2 hrs | $0* |
| **Stripe Radar** | Anti-fraude automático | ⭐☆☆☆☆ | 2 min | $0 |
| **Validaciones Custom** | Anti-fraude adicional | ⭐⭐⭐☆☆ | 4 hrs | $0 |
| **reCAPTCHA** | Anti-bots | ⭐⭐☆☆☆ | 30 min | $0 |
| **2FA** | Seguridad cuenta | ⭐⭐⭐☆☆ | 3 hrs | $0 |

*Solo fees de Stripe

---

## 💰 Proveedores y Costos {#proveedores-y-costos}

### Procesador de Pagos: Stripe

**Fees:**
```
Tarjetas nacionales: 2.9% + $3 MXN
Tarjetas internacionales: 3.6% + $3 MXN
OXXO/SPEI: 1.4% + $3 MXN (máx $300)
Sin cuota mensual
Sin setup fee
```

**Incluye GRATIS:**
- 3D Secure (SCA)
- Stripe Radar (anti-fraude básico)
- Dashboard completo
- API REST
- Webhooks
- Soporte email

**Alternativas:**

**PayPal:**
```
Fees: 4.4% + fijo
Más caro pero más familiar para usuarios
```

**Mercado Pago:**
```
Fees: 4.99% + IVA
Popular en LATAM
```

**Conekta (México):**
```
Fees: 2.9% + $3 MXN (similar Stripe)
Enfocado en México
OXXO/SPEI nativos
```

### Facturación: Facturapi vs SW Sapien

**Por etapas:**

**0-20 facturas/mes:**
- Facturapi FREE: $0
- **Costo por factura:** $0

**100 facturas/mes:**
- Facturapi Pro: $499/mes
- **Costo por factura:** $4.99 MXN

**500 facturas/mes:**
- SW Sapien: $700/mes
- **Costo por factura:** $1.40 MXN

**1,000 facturas/mes:**
- SW Sapien Enterprise: $1,000/mes
- **Costo por factura:** $1 MXN

### Hosting y Servicios

**Hosting Laravel (opciones):**
```
Railway: $5-20 USD/mes
DigitalOcean: $12-24 USD/mes
AWS Lightsail: $5-10 USD/mes
Laravel Forge + servidor: $19 + $12 USD/mes
```

**Base de datos:**
```
PostgreSQL (Railway/Digital Ocean): Incluido
MySQL (Planetscale): Free tier disponible
```

**Storage de imágenes:**
```
AWS S3: $0.023/GB + transferencia
Cloudflare R2: $0.015/GB (más barato)
```

**Email transaccional:**
```
Resend: 3,000 emails/mes gratis
AWS SES: $0.10 por 1,000 emails
Postmark: 100/mes gratis
```

### Costo Total Mensual Estimado

**Fase MVP (sin pagos reales):**
```
Hosting: $10 USD
Base de datos: $0 (incluido)
Storage: $2 USD
Email: $0 (free tier)
Total: ~$12 USD/mes (~$240 MXN)
```

**Fase Beta (100 transacciones/mes):**
```
Hosting: $20 USD
Facturación: $499 MXN
Stripe fees: Variable (usuarios pagan)
Storage: $5 USD
Email: $5 USD
Total: ~$1,300 MXN/mes
```

**Fase Producción (500 transacciones/mes):**
```
Hosting: $50 USD (~$1,000 MXN)
Facturación: $700 MXN
Stripe fees: Variable
Storage: $20 USD (~$400 MXN)
Email: $10 USD (~$200 MXN)
Total: ~$2,300 MXN/mes
```

---

## 🗺️ Roadmap de Implementación {#roadmap}

### Fase 1: MVP - Core Sin Pagos (ACTUAL)
**Objetivo:** Validar idea sin inversión en pagos

**Features:**
- ✅ Sistema de usuarios
- ✅ CRUD mascotas perdidas/encontradas
- ✅ Búsqueda y filtros
- ✅ Geolocalización
- ✅ Sistema de imágenes
- ✅ Documentos legales completos
- ❌ Sin pagos reales
- ❌ Sin facturación

**Duración:** 2-3 meses  
**Costo:** ~$240 MXN/mes (hosting básico)

---

### Fase 2: Beta - Pagos Básicos
**Objetivo:** Habilitar donaciones y validar modelo de comisiones

**Features:**
- ✅ Stripe + Cashier integración
- ✅ Donaciones al sitio
- ✅ SSL/TLS (Let's Encrypt)
- ✅ 3D Secure automático
- ✅ Stripe Radar (anti-fraude)
- ✅ Facturación opcional (Facturapi Free)
- ✅ Recibos simples en PDF
- ⚠️ Sistema de recompensas (mockup)
- ❌ Sin marketplace aún

**Implementación:**
1. Instalar Cashier
2. Configurar Stripe (modo test)
3. Crear flujo de donaciones
4. Implementar recibos PDF
5. Integrar Facturapi (sandbox)
6. Testing completo
7. Deploy beta privada

**Duración:** 3-4 semanas  
**Costo:** ~$700 MXN/mes

---

### Fase 3: Recompensas
**Objetivo:** Modelo de negocio core funcional

**Features:**
- ✅ Sistema de recompensas completo
- ✅ Retención de fondos 7 días
- ✅ Disputas y mediación
- ✅ Facturación automática activada
- ✅ Anti-fraude custom (validaciones)
- ✅ Notificaciones email/SMS

**Implementación:**
1. Crear modelo Recompensa
2. Flujo: Ofrecer → Retener → Liberar
3. Sistema de disputas
4. Dashboard admin para mediación
5. Facturación automática post-compra
6. Testing exhaustivo

**Duración:** 4-6 semanas  
**Costo:** ~$1,300 MXN/mes

---

### Fase 4: Marketplace
**Objetivo:** Plataforma completa con productos/servicios

**Features:**
- ✅ Perfiles de empresa
- ✅ CRUD productos
- ✅ CRUD servicios
- ✅ Sistema de inventario
- ✅ Búsqueda y filtros avanzados
- ✅ Reviews y ratings
- ✅ Chat entre usuarios
- ✅ Sistema de envíos
- ✅ Facturación masiva (SW Sapien)

**Implementación:**
1. Modelo de Empresa verificada
2. CRUD marketplace
3. Sistema de reviews
4. Integración logística
5. Chat en tiempo real
6. Migrar a SW Sapien
7. Testing completo

**Duración:** 8-12 semanas  
**Costo:** ~$2,300 MXN/mes

---

### Fase 5: Escala y Optimización
**Objetivo:** Optimizar para alto volumen

**Features:**
- ✅ Stripe Connect (cuentas empresas)
- ✅ Facturación masiva optimizada
- ✅ CDN para imágenes
- ✅ Cache avanzado
- ✅ Queue workers
- ✅ Monitoring y alertas
- ✅ A/B testing
- ✅ Analytics avanzado

**Duración:** Continuo  
**Costo:** Variable según volumen

---

## 🛠️ Stack Tecnológico Recomendado {#stack-tecnológico}

### Backend
```
Laravel 12
PHP 8.3
PostgreSQL/MySQL
Redis (cache + queues)
```

### Pagos y Facturación
```
Laravel Cashier (Stripe)
Stripe API v2024
Facturapi PHP SDK
```

### Frontend
```
Blade + Alpine.js (actual)
O migrar a: Inertia.js + Vue 3/React
Tailwind CSS 4
Stripe.js (payments)
```

### Infraestructura
```
Hosting: Railway/DigitalOcean
Storage: AWS S3 / Cloudflare R2
Email: Resend / AWS SES
SSL: Let's Encrypt
CDN: Cloudflare
```

### Monitoring y Logs
```
Laravel Telescope (dev)
Sentry (errores producción)
Laravel Pulse (metrics)
```

### Testing
```
PHPUnit
Pest (alternativa)
Laravel Dusk (E2E)
Stripe Test Mode
```

---

## 📚 Recursos y Enlaces

### Documentación Oficial
- [Laravel Cashier](https://laravel.com/docs/11.x/billing)
- [Stripe API](https://stripe.com/docs/api)
- [Facturapi Docs](https://docs.facturapi.io)
- [SAT - Facturación](https://www.sat.gob.mx/tramites/29166/expide-comprobantes-fiscales)

### Tutoriales Recomendados
- [Laracasts - Stripe Payment Processing](https://laracasts.com/series/stripe-billing-with-cashier)
- [Stripe Radar Setup](https://stripe.com/docs/radar)
- [Laravel Subscriptions Deep Dive](https://laracasts.com/series/build-a-saas-platform-with-laravel)

### Comunidades
- [Laravel México](https://www.meetup.com/Laravel-Mexico/)
- [Stripe Developer Community](https://stripe.com/community)
- [r/laravel](https://reddit.com/r/laravel)

---

## ✅ Checklist Pre-Implementación

### Antes de Fase 2 (Pagos):
- [ ] Core de mascotas completamente funcional
- [ ] Mínimo 50 usuarios beta activos
- [ ] Documentos legales aprobados por abogado
- [ ] Cuenta Stripe creada y verificada
- [ ] SSL configurado en producción
- [ ] Backups automatizados
- [ ] Plan de pruebas definido

### Antes de Fase 3 (Recompensas):
- [ ] Facturapi cuenta creada
- [ ] 10+ donaciones exitosas en beta
- [ ] Sistema de disputas diseñado
- [ ] Políticas de reembolso claras
- [ ] Soporte técnico definido

### Antes de Fase 4 (Marketplace):
- [ ] 5+ empresas interesadas
- [ ] Proceso verificación empresas definido
- [ ] Sistema de reviews probado
- [ ] Logistics partner seleccionado
- [ ] Migración a SW Sapien planificada

---

## 📝 Notas Finales

**Este documento es una guía de referencia.** Debe actualizarse según:
- Cambios en regulaciones fiscales (SAT)
- Actualizaciones de APIs (Stripe, Facturapi)
- Feedback de usuarios
- Métricas de negocio

**Última actualización:** 6 de febrero de 2026  
**Próxima revisión:** Al completar Fase 1 (MVP Core)

---

## 🤝 Contactos Útiles

**Soporte Técnico:**
- Stripe Support: https://support.stripe.com
- Facturapi Support: soporte@facturapi.io
- Laravel Community: https://laracasts.com/discuss

**Fiscal/Legal:**
- SAT Atención Telefónica: 55 627 22 728
- PROFECO: 800 468 87 22
- Asesor fiscal: (Contratar cuando sea necesario)

---

**Documento creado en conversación con GitHub Copilot**  
**Proyecto:** PatitasPerdidas - Plataforma de Mascotas Perdidas  
**Para referencia en Fase 2 de desarrollo**
