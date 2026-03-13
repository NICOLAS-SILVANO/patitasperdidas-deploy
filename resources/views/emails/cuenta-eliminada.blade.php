{{--
    Email de confirmación cuando la cuenta es eliminada definitivamente.
    Variables: $usuario (modelo Usuario), $porAdmin (bool)
--}}
@extends('emails.layout')

@section('title', 'Cuenta eliminada - PatitasPerdidas')
@section('preheader', 'Tu cuenta en PatitasPerdidas ha sido eliminada permanentemente.')

@section('heading')
Tu cuenta ha sido eliminada
@endsection

@section('body')
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Hola <strong>{{ $usuario->nombres }}</strong>,
    </p>
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        @if($porAdmin)
            Un administrador de <strong style="color:#8c5b3d;">PatitasPerdidas</strong>
            ha eliminado permanentemente tu cuenta.
        @else
            Tu cuenta en <strong style="color:#8c5b3d;">PatitasPerdidas</strong>
            ha sido eliminada permanentemente según tu solicitud.
        @endif
    </p>

    {{-- Card informativa sobre qué pasa después --}}
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
           style="background-color:#f6ede3;border-left:4px solid #bb5a3a;
                  border-radius:0 8px 8px 0;margin:20px 0;">
        <tr>
            <td style="padding:16px 20px;">
                <p style="margin:0 0 8px;font-size:12px;font-weight:600;color:#4b2d1d;
                          text-transform:uppercase;letter-spacing:0.5px;">
                    ¿Qué sucede con tus datos?
                </p>
                <ul style="margin:0;padding-left:18px;">
                    <li style="font-size:13px;color:#2f1c12;line-height:1.7;">
                        Tus datos personales serán eliminados de forma segura
                    </li>
                    <li style="font-size:13px;color:#2f1c12;line-height:1.7;">
                        Los reportes de mascotas activos podrían ser desasociados
                    </li>
                    <li style="font-size:13px;color:#2f1c12;line-height:1.7;">
                        Esta acción <strong>no puede revertirse</strong>
                    </li>
                </ul>
            </td>
        </tr>
    </table>

    @if(!$porAdmin)
    <p style="margin:0 0 16px;font-size:15px;color:#2f1c12;line-height:1.6;">
        Si eliminaste tu cuenta por error o si cambias de opinión, puedes registrarte
        nuevamente en cualquier momento. Las mascotas te necesitan y siempre serás bienvenido.
    </p>
    @endif

    <p style="margin:0;font-size:14px;color:#5a4a42;line-height:1.6;">
        Si tienes preguntas o esto fue un error, escríbenos a
        <a href="mailto:{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}"
           style="color:#c7814f;">{{ config('mail.from.address', 'soporte@patitasperdidas.com') }}</a>.
    </p>
@endsection

@section('cta_url', config('app.url') . '/registro')
@section('cta_text', 'Crear una nueva cuenta')
