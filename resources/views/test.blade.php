<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Toll Declaration with Background</title>
    <style>
        @page {
            margin: 0px;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            position: relative;
        }

        .page {
            width: 210mm;
            height: 297mm;
            position: relative;
        }

        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 210mm;
            height: 297mm;
            z-index: 0;
        }

        .content {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            padding: 50px;
        }

        .field {
            position: absolute;
            font-size: 15px;
            letter-spacing: 2px;
        }

        .field-box {
            position: absolute;
            font-size: 15px;
            letter-spacing: 9px;
        }

        /* Example positions — you must customize these to match the SVG form layout */
        .toll-number {
            top: 165px;
            left: 179px;
        }

        .toll-number-2 {
            top: 165px;
            left: 372px;
        }

        .vehicle-reg {
            top: 165px;
            left: 590px;
        }

        .auth-witness-name {
            top: 674px;
            left: 216px;
            width: 500px;
        }
    </style>
</head>

<body>
    {{-- {{ dd(file_exists(public_path('images/logo_blackw.png'))); }} --}}
    <div class="page">
        {{-- SVG as background --}}
        {{-- <img src="{{ asset('images/logo_blackw.png') }}" alt="Ridelender" /> --}}
        <img src="{{ asset('storage/toll_bg.svg') }}"
            style="width: 210mm; height: 297mm; position: absolute; top: 0; left: 0;" alt="Ridelender" />

        {{-- Overlay text --}}
        <div class="content">
            <div class="field-box toll-number">5544514</div>
            <div class="field-box toll-number-2">12</div>
            <div class="field-box vehicle-reg">TEST123</div>
            <div class="field auth-witness-name">Farzana Begum Mujibur Rahman</div>
            {{-- Add more fields as needed --}}
        </div>
    </div>

</body>

</html>