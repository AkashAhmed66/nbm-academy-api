<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate</title>
    <style>
        @page { size: A4 landscape; margin: 0; }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body {
            width: 297mm;
            height: 210mm;
            font-family: 'DejaVu Sans', sans-serif;
            color: #1a1a1a;
        }

        .sheet {
            position: relative;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
        }

        .bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: 0;
        }

        /* Top-left shield badge */
        .badge {
            position: absolute;
            top: 20mm;
            left: 30mm;
            width: 26mm;
            height: 26mm;
            z-index: 2;
        }

        /* Centred NBM wordmark */
        .logo {
            position: absolute;
            top: 18mm;
            left: 131mm;
            width: 35mm;
            z-index: 2;
        }

        /* Certificate number + date, top-right (kept clear of the corner seal) */
        .meta {
            position: absolute;
            top: 26mm;
            right: 42mm;
            text-align: right;
            font-size: 10.5pt;
            line-height: 1.7;
            color: #2b2b2b;
            z-index: 2;
        }
        .meta strong { font-weight: bold; }

        /* Company name */
        .company {
            position: absolute;
            top: 60mm;
            left: 0;
            width: 297mm;
            text-align: center;
            font-size: 30pt;
            font-weight: bold;
            letter-spacing: 1px;
            color: #141414;
            z-index: 1;
        }

        .awarded {
            position: absolute;
            top: 92mm;
            left: 0;
            width: 297mm;
            text-align: center;
            font-size: 15pt;
            color: #3a3a3a;
            z-index: 1;
        }

        .name {
            position: absolute;
            top: 104mm;
            left: 24mm;
            width: 249mm;
            text-align: center;
            font-family: 'DejaVu Serif', serif;
            font-size: 30pt;
            font-weight: bold;
            color: #13294a;
            z-index: 1;
        }

        .program {
            position: absolute;
            top: 122mm;
            left: 44mm;
            width: 209mm;
            text-align: center;
            font-size: 14pt;
            line-height: 1.5;
            color: #2b2b2b;
            z-index: 1;
        }

        /* Signature / QR row */
        .sig {
            position: absolute;
            top: 165mm;
            width: 80mm;
            text-align: center;
            z-index: 2;
        }
        .sig-left { left: 22mm; }
        .sig-right { left: 195mm; }

        .sig-img { height: 15mm; margin-bottom: 1mm; }
        .sig-line {
            border-top: 1px solid #1a1a1a;
            width: 62mm;
            margin: 0 auto 2.5mm;
        }
        .sig-name { font-size: 12pt; font-weight: bold; color: #141414; }
        .sig-role { font-size: 10.5pt; color: #444; margin-top: 0.5mm; }

        .qr {
            position: absolute;
            top: 166mm;
            left: 133.5mm;
            width: 30mm;
            text-align: center;
            z-index: 2;
        }
        .qr-img { width: 30mm; height: 30mm; display: block; }
        .qr-cap {
            font-size: 7pt;
            color: #555;
            margin-top: 1mm;
            letter-spacing: 0.3px;
        }
    </style>
</head>
<body>
    <div class="sheet">
        @if($bgUri)
            <img class="bg" src="{{ $bgUri }}" alt="">
        @endif

        @if($badgeUri)
            <img class="badge" src="{{ $badgeUri }}" alt="">
        @endif

        @if($logoUri)
            <img class="logo" src="{{ $logoUri }}" alt="">
        @endif

        <div class="meta">
            <div>Certificate #: <strong>{{ $certificateNumber }}</strong></div>
            <div>Date: <strong>{{ $issuedDate }}</strong></div>
        </div>

        <div class="company">NBM INTERNATIONAL LTD</div>

        <div class="awarded">This certificate is proudly awarded to</div>

        <div class="name">{{ $name }}</div>

        <div class="program">{{ $program }}</div>

        <div class="sig sig-left">
            @if($signTrainingUri)
                <img class="sig-img" src="{{ $signTrainingUri }}" alt="">
            @endif
            <div class="sig-line"></div>
            <div class="sig-name">Nuruzzaman Uzzal</div>
            <div class="sig-role">Head of Training</div>
        </div>

        <div class="qr">
            @if($qrUri)
                <img class="qr-img" src="{{ $qrUri }}" alt="Verification QR code">
            @endif
            <div class="qr-cap">Scan to verify</div>
        </div>

        <div class="sig sig-right">
            @if($signManagingUri)
                <img class="sig-img" src="{{ $signManagingUri }}" alt="">
            @endif
            <div class="sig-line"></div>
            <div class="sig-name">Mosharaf Hossain</div>
            <div class="sig-role">Managing Director</div>
        </div>
    </div>
</body>
</html>
