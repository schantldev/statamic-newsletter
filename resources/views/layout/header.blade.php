@if (isset($logo))
    <table style="width: 100%; background-color: {{ $backgroundColor }};" cellpadding="0" cellspacing="0" role="none">
        <tr>
            <td>&zwj;</td>
            <td style="width: 600px; max-width: 100%;">
                <table style="width: 100%;" cellpadding="0" cellspacing="0" role="none">
                    <tr>
                        <td style="background-color: #ffffff; padding: 32px; text-align: center;">
                            <img src="{{ $message->embed($logo->resolvedPath()) }}" width="220" alt="{{ $fromName }}" style="max-width: 100%; vertical-align: middle;">
                        </td>
                    </tr>
                </table>
            </td>
            <td>&zwj;</td>
        </tr>
    </table>
@endif