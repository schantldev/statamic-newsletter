<table style="background-color: {{ $backgroundColor }}; width: 100%;" cellpadding="0" cellspacing="0" role="none">
    <tr>
        <td>&zwj;</td>
        <td style="background-color: #ffffff; width: 600px; max-width: 100%;">
            <table style="width: 100%;" cellpadding="0" cellspacing="0" role="none">
                <tr>
                    <td style="padding: 0 24px; text-align: left; font-size: 15px; line-height: 16px; color: {{ $bodyColor }} !important;">
                        {!! \Statamic\Facades\Antlers::parse($set->text, $__data) !!}
                    </td>
                </tr>
            </table>
        </td>
        <td>&zwj;</td>
    </tr>
</table>
