@use(Illuminate\Support\Uri)
<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml">
<head>
    <meta charset="utf-8">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no, url=no">
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings xmlns:o="urn:schemas-microsoft-com:office:office">
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <style>
        td,th,div,p,a,h1,h2,h3,h4,h5,h6 {
            font-family: "Segoe UI", sans-serif;
            mso-line-height-rule: exactly;
        }
        .mso-break-all {word-break: break-all;}
    </style>
    <![endif]-->
    <title>{{ $subject }}</title>
    @include('newsletter::layout.style')
</head>
<body style="background-color: {{ $backgroundColor }}; margin: 0; padding: 0; width: 100%; word-break: break-word; -webkit-font-smoothing: antialiased">
<div role="article" aria-roledescription="email" aria-label="{{ $subject }}" lang="en" style="font-family: Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif">
    @include('newsletter::layout.header')

    @yield('content')

    @include('newsletter::layout.footer')
</div>
</body>
</html>