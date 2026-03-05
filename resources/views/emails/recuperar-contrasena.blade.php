{{--
    Email para recuperar contraseña (reset password).
    Variables: $usuario (modelo Usuario), $resetUrl (string)
--}}
@extends('emails.layout')

@section('title', 'Recupera tu contraseña - PatitasPerdidas')
@section('preheader', 'Recibimos una solicitud para restablecer la contraseña de tu cuenta.')

@section('heading')
Restablecer contraseña
@endsection

@section('body')
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Hola <strong>{{ $usuario->nombres }}</strong>,
    </p>
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Recibimos una solicitud para restablecer la contraseña de tu cuenta en
        <strong style="color:#8c5b3d;">PatitasPerdidas</strong>.
        Haz clic en el botón de abajo para crear una nueva contraseña.
    </p>

    {{-- Aviso de expiración --}}
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
           style="background-color:#f6ede3;border-left:4px solid #e7b478;
                  border-radius:0 8px 8px 0;margin:20px 0;">
        <tr>
            <td style="padding:14px 18px;">
                <p style="margin:0;font-size:13px;color:#4b2d1d;line-height:1.5;">
                    Este enlace expira en
                    <strong>{{ config('auth.passwords.users.expire', 60) }} minutos</strong>.
                    Si no lo usas a tiempo, deberás solicitar otro.
                </p>
            </td>
        </tr>
    </table>

    {{-- Botón principal (duplicado aquí por prominencia) --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:28px 0 20px;">
        <tr>
            <td style="border-radius:8px;background-color:#8c5b3d;">
                <a href="{{ $resetUrl }}"
                   style="display:inline-block;padding:14px 36px;color:#fff8f0;
                          font-size:15px;font-weight:600;text-decoration:none;border-radius:8px;">
                    Restablecer contraseña
                </a>
            </td>
        </tr>
    </table>

    {{-- Enlace de texto como fallback --}}
    <p style="margin:0 0 8px;font-size:13px;color:#7d6d65;line-height:1.5;">
        Si el botón no funciona, copia y pega este enlace en tu navegador:
    </p>
    <p style="margin:0 0 20px;font-size:12px;word-break:break-all;">
        <a href="{{ $resetUrl }}" style="color:#c7814f;">{{ $resetUrl }}</a>
    </p>

    <p style="margin:0;font-size:14px;color:#5a4a42;line-height:1.6;">
        Si <strong>no solicitaste</strong> restablecer tu contraseña, ignora este mensaje.
        Tu cuenta sigue segura y la contraseña no cambiará.
    </p>
@endsection
