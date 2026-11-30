<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" media="screen">
<style>
    strong {
        font-weight: 600;
    }

    .bg-primary {
        background-color: {{ $primaryColor }};
    }

    .bg-primary:hover {
        background-color: {{ $primaryComplementaryColor }} !important;
    }

    .bg-separator {
        background-color: {{ $separatorColor }};
    }

    .main-text a, .main-text a:visited {
        color: {{ $linkColor }}
            }

    .text-footer {
        color: {{ $footerColor }};
    }

    .address-footer {
        color: {{ $footerColor }};
    }

    .address-footer a, .address-footer a:visited {
        color: {{ $linkColor }}
            }

    .address-footer p:first-child {
        margin-top: 0;
    }

    .text-footer:hover {
        color: {{ $footerColorDark }} !important;
    }

    .hover-no-underline:hover {
        text-decoration: none !important;
    }

    @media (max-width: 599px) {
        .sm-block {
            display: block !important;
        }

        .sm-w-full {
            width: 100% !important;
        }

        .sm-leading-6 {
            line-height: 24px !important;
        }

        .sm-float-none {
            float: none !important;
        }

        .sm-mb-11 {
            margin-bottom: 44px !important;
        }

        .sm-ml-0 {
            margin-left: 0 !important;
        }

        .sm-table-footer-group {
            display: table-footer-group !important;
        }

        .sm-table-header-group {
            display: table-header-group !important;
        }
    }

    @media (max-width: 430px) {
        .xs-block {
            display: block !important;
        }

        .xs-w-full {
            width: 100% !important;
        }

        .xs-leading-11 {
            line-height: 44px !important;
        }

        .xs-leading-2 {
            line-height: 8px !important;
        }
    }
</style>