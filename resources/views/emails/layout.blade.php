{{--
    Layout base para todos los emails de PatitasPerdidas.
    Inline CSS obligatorio: los clientes de correo ignoran hojas externas.

    Variables esperadas del padre (via @yield):
      - title     : Asunto/título del email
      - preheader : Texto oculto de preview (antes del body)
      - content   : Cuerpo del mensaje
      - cta_url   : URL del botón CTA (opcional)
      - cta_text  : Texto del botón CTA (opcional)
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'PatitasPerdidas')</title>
    <!--[if mso]>
    <noscript>
        <xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml>
    </noscript>
    <![endif]-->
</head>
<body style="margin:0;padding:0;background-color:#f6ede3;font-family:'Segoe UI',Helvetica,Arial,sans-serif;">

    {{-- Preheader invisible (aparece en preview del correo) --}}
    <div style="display:none;max-height:0;overflow:hidden;font-size:1px;line-height:1px;color:#f6ede3;">
        @yield('preheader', 'Mensaje de PatitasPerdidas')
        &nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;
    </div>

    {{-- Wrapper principal --}}
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
           style="background-color:#f6ede3;min-width:100%;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                {{-- Contenedor del email --}}
                <table role="presentation" cellpadding="0" cellspacing="0" width="600"
                       style="max-width:600px;width:100%;background-color:#fff8f0;border-radius:12px;
                              box-shadow:0 2px 12px rgba(47,28,18,0.10);overflow:hidden;">

                    {{-- ── CABECERA con logo de la app ──────────────────── --}}
                    <tr>
                        <td align="center"
                            style="background-color:#8c5b3d;padding:28px 40px;">
                            <a href="{{ config('app.url') }}" style="text-decoration:none;">
                                @php
                                    $logoFile = public_path('images/brand/patitas-logo.jpg');
                                @endphp
                                @if(file_exists($logoFile))
                                <img src="{{ $message->embed($logoFile) }}"
                                     alt="PatitasPerdidas"
                                     width="80" height="80"
                                     style="display:block;border-radius:50%;border:3px solid #e7b478;
                                            margin:0 auto 12px;">
                                @endif
                                <span style="color:#fff8f0;font-size:22px;font-weight:700;
                                             letter-spacing:0.5px;display:block;">
                                    PatitasPerdidas
                                </span>
                                <span style="color:#e7b478;font-size:12px;display:block;margin-top:2px;">
                                    Juntos encontramos a los que se pierden
                                </span>
                            </a>
                        </td>
                    </tr>

                    {{-- ── CUERPO DEL MENSAJE ───────────────────────────── --}}
                    <tr>
                        <td style="padding:40px 48px 32px;">

                            {{-- Título del email --}}
                            <h1 style="margin:0 0 20px;font-size:22px;font-weight:700;
                                       color:#4b2d1d;line-height:1.3;">
                                @yield('heading')
                            </h1>

                            {{-- Contenido específico por tipo de email --}}
                            @yield('body')

                            {{-- Botón CTA (opcional) --}}
                            @hasSection('cta_url')
                            <table role="presentation" cellpadding="0" cellspacing="0"
                                   width="100%" style="margin:32px 0 0;">
                                <tr>
                                    <td align="center">
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="border-radius:8px;background-color:#8c5b3d;">
                                                    <a href="@yield('cta_url')"
                                                       style="display:inline-block;padding:14px 32px;
                                                              color:#fff8f0;font-size:15px;font-weight:600;
                                                              text-decoration:none;border-radius:8px;">
                                                        @yield('cta_text', 'Ir a PatitasPerdidas')
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            @endif

                        </td>
                    </tr>

                    {{-- ── DIVISOR ──────────────────────────────────────── --}}
                    <tr>
                        <td style="padding:0 48px;">
                            <hr style="border:none;border-top:1px solid rgba(47,28,18,0.12);margin:0;">
                        </td>
                    </tr>

                    {{-- ── FOOTER DEL EMAIL ─────────────────────────────── --}}
                    <tr>
                        <td style="padding:24px 48px 28px;background-color:#fff8f0;">
                            <p style="margin:0 0 8px;font-size:12px;color:#7d6d65;line-height:1.5;">
                                Si no reconoces esta actividad, ignora este mensaje o
                                <a href="mailto:{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}"
                                   style="color:#c7814f;text-decoration:underline;">
                                    contáctanos
                                </a>.
                            </p>
                            <p style="margin:0 0 8px;font-size:12px;color:#7d6d65;line-height:1.5;">
                                <a href="mailto:{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}"
                                      style="color:#c7814f;text-decoration:none;">
                                    {{ config('mail.from.address', 'soporte@patitasperdidas.com') }}
                                </a>
                                &nbsp;·&nbsp;
                                <a href="{{ config('app.url') }}"
                                      style="color:#c7814f;text-decoration:none;">
                                    {{ parse_url(config('app.url'), PHP_URL_HOST) }}
                                </a>
                            </p>
                            <p style="margin:8px 0 16px;font-size:11px;color:#a89a94;">
                                © {{ now()->year }} PatitasPerdidas. Hecho con amor para las mascotas perdidas.
                            </p>

                            {{-- Divisor empresa --}}
                            <hr style="border:none;border-top:1px solid rgba(47,28,18,0.08);margin:0 0 16px;">

                            {{-- Logo empresa desarrolladora --}}
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <p style="margin:0 0 8px;font-size:10px;color:#b8a89e;
                                                  text-transform:uppercase;letter-spacing:0.8px;">
                                            Desarrollado por
                                        </p>
                                        @php
                                            $qtFile = public_path('images/brand/quintet-tech.png');
                                        @endphp
                                        @if(file_exists($qtFile))
                                        <img src="{{ $message->embed($qtFile) }}"
                                             alt="Quintet Tech"
                                             height="36"
                                             style="display:block;margin:0 auto;max-width:160px;">
                                        @else
                                        <span style="font-size:13px;font-weight:700;color:#8c5b3d;
                                                     letter-spacing:0.5px;">Quintet Tech</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
                {{-- Fin contenedor --}}

            </td>
        </tr>
    </table>

</body>
</html>
