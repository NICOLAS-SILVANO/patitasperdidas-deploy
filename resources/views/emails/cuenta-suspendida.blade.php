{{--
    Email de aviso cuando la cuenta es suspendida.
    Variables: $usuario (modelo Usuario), $razon (string|null), $porAdmin (bool)
--}}
@extends('emails.layout')

@section('title', 'Tu cuenta ha sido suspendida - PatitasPerdidas')
@section('preheader', 'Información importante sobre el estado de tu cuenta en PatitasPerdidas.')

@section('heading')
Cuenta suspendida temporalmente
@endsection

@section('body')
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Hola <strong>{{ $usuario->nombres }}</strong>,
    </p>
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        @if($porAdmin)
            Un administrador de <strong style="color:#8c5b3d;">PatitasPerdidas</strong>
            ha suspendido temporalmente tu cuenta.
        @else
            Has suspendido temporalmente tu propia cuenta en
            <strong style="color:#8c5b3d;">PatitasPerdidas</strong>.
        @endif
    </p>

    {{-- Card de motivo (si hay razón) --}}
    @if($razon)
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
           style="background-color:#f6ede3;border-left:4px solid #d89263;
                  border-radius:0 8px 8px 0;margin:20px 0;">
        <tr>
            <td style="padding:16px 20px;">
                <p style="margin:0 0 6px;font-size:12px;font-weight:600;color:#4b2d1d;
                          text-transform:uppercase;letter-spacing:0.5px;">
                    Motivo de la suspensión
                </p>
                <p style="margin:0;font-size:14px;color:#2f1c12;line-height:1.5;">
                    {{ $razon }}
                </p>
            </td>
        </tr>
    </table>
    @endif

    <p style="margin:0 0 12px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Mientras tu cuenta esté suspendida:
    </p>
    <ul style="margin:0 0 16px;padding-left:20px;">
        @if($porAdmin)
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">No podrás iniciar sesión hasta que un administrador te reactive</li>
        @else
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">Puedes volver a iniciar sesión en cualquier momento para reactivarla</li>
        @endif
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">Tus reportes activos seguirán visibles</li>
        <li style="font-size:14px;color:#2f1c12;line-height:1.8;">Tu información y mascotas estarán protegidas</li>
    </ul>

    @if($porAdmin)
    <p style="margin:0;font-size:14px;color:#5a4a42;line-height:1.6;">
        Si crees que esto fue un error, comunícate con nosotros a
        <a href="mailto:{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}"
           style="color:#c7814f;">{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}</a>
        para resolver la situación.
    </p>
    @else
    <p style="margin:0;font-size:14px;color:#5a4a42;line-height:1.6;">
        Para reactivar tu cuenta, simplemente <strong>inicia sesión de nuevo</strong>
        en PatitasPerdidas y quedará activa de inmediato.
        Si necesitas ayuda escríbenos a
        <a href="mailto:{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}"
           style="color:#c7814f;">{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}</a>.
    </p>
    @endif
@endsection

@section('cta_url', 'mailto:' . config('mail.from.address', 'soporte@patitasperdidas.com'))
@section('cta_text', 'Contactar soporte')
