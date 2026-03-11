{{--
    Email de bienvenida al registrarse en PatitasPerdidas.
    Variables: $usuario (modelo Usuario)
--}}
@extends('emails.layout')

@section('title', '¡Bienvenido/a a PatitasPerdidas!')
@section('preheader', '¡Tu cuenta ha sido creada con éxito! Empieza a ayudar a mascotas perdidas.')
@section('heading')
¡Bienvenido/a, {{ $usuario->nombres }}!
@endsection

@section('body')
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Nos alegra mucho que formes parte de la comunidad de
        <strong style="color:#8c5b3d;">PatitasPerdidas</strong>. Tu cuenta fue creada exitosamente.
    </p>

    {{-- Card de datos de la cuenta --}}
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
           style="background-color:#f6ede3;border-radius:8px;margin:20px 0;">
        <tr>
            <td style="padding:20px 24px;">
                <p style="margin:0 0 8px;font-size:13px;font-weight:600;color:#4b2d1d;
                          text-transform:uppercase;letter-spacing:0.5px;">
                    Tu cuenta
                </p>
                <p style="margin:0 0 6px;font-size:14px;color:#2f1c12;">
                    <strong>{{ $usuario->nombres }} {{ $usuario->apellidos }}</strong>
                </p>
                <p style="margin:0 0 6px;font-size:14px;color:#2f1c12;">
                    {{ $usuario->correo_electronico }}
                </p>
                <p style="margin:0;font-size:14px;color:#2f1c12;">
                     Registro vía <strong>{{ $usuario->proveedor->etiqueta() }}</strong>
                </p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 12px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Con tu cuenta puedes:
    </p>
    <ul style="margin:0 0 16px;padding-left:20px;">
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">
            Reportar mascotas perdidas y avistamientos
        </li>
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">
            Participar en adopciones
        </li>
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">
            Compartir historias de éxito
        </li>
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">
            Recibir notificaciones de mascotas cerca de ti
        </li>
    </ul>

    <p style="margin:0;font-size:14px;color:#5a4a42;line-height:1.6;">
        Si no creaste esta cuenta, puedes ignorar este mensaje o
        <a href="mailto:{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}"
           style="color:#c7814f;">contactarnos</a>.
    </p>
@endsection

@section('cta_url', config('app.url') . '/perfil')
@section('cta_text', 'Ir a mi perfil')
