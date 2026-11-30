<table style="background-color: {{ $backgroundColor }}; width: 100%;" cellpadding="0" cellspacing="0" role="none">
    <tr>
        <td>&zwj;</td>
        <td style="background-color: #ffffff; width: 600px; max-width: 100%; padding-bottom: 24px; padding-top: 24px;">
            <table style="width: 100%;" cellpadding="0" cellspacing="0" role="none">
                <tr>
                    <td style="padding: 0 24px;">
                        <table style="width: 100%;" cellpadding="0" cellspacing="0" role="none">
                            <tr>
                                <td  style="vertical-align: top;">
                                    <table style="width: 100%;" cellpadding="0" cellspacing="0" role="none">
                                        <tr>
                                            <td class="xs-block xs-w-full" style="width: 338px; vertical-align: top">
                                                <div class="address-footer" style="margin: 0 0 8px; font-size: 14px; line-height: 20px; text-decoration: none;">
                                                    ACME Inc.<br>
                                                    Rad Way 1, FL
                                                </div>
                                            </td>
                                            <td class="xs-block xs-leading-11" style="width: 44px">&zwj;</td>
                                            <td class="xs-block xs-w-full" style="width: 170px; vertical-align: top">
                                                <p style="margin: 0 0 10px; font-size: 16px; line-height: 24px; font-weight: 600; color: {{ $bodyColorDark }}">
                                                    Links
                                                </p>
                                                <p style="margin: 0 0 8px;">
                                                    <a href="#" class="text-footer" style="font-size: 14px; line-height: 20px; text-decoration: none;">
                                                        Link 1
                                                    </a>
                                                </p>
                                                <p style="margin: 0 0 8px;">
                                                    <a href="#" class="text-footer" style="font-size: 14px; line-height: 20px; text-decoration: none;">
                                                        Link 2
                                                    </a>
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div role="separator" class="bg-separator" style="margin: 24px 0; height: 1px; line-height: 1px;">&zwj;</div>
                                </td>
                            </tr>
                            <tr role="separator">
                                <td style="line-height: 24px;">&zwj;</td>
                            </tr>
                            <tr>
                                <td>
                                    <table style="width: 100%; table-layout: fixed;" cellpadding="0" cellspacing="0" role="none">
                                        <tr>
                                            <td class="sm-table-footer-group">
                                                <p style="margin: 0; font-size: 14px; line-height: 24px; color: {{ $footerColor }};">
                                                    &copy; {{ now()->format('Y') }} {{ $fromName }}
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
        <td>&zwj;</td>
    </tr>
</table>