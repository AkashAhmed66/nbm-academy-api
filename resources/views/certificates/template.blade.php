<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            font-family: Georgia, 'Times New Roman', serif;
            color: #13244a;
        }

        .certificate {
            position: relative;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
        }

        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            display: block;
            z-index: 0;
        }

        .content {
            position: absolute;
            top: 36mm;
            left: 24mm;
            right: 24mm;
            bottom: 24mm;
            text-align: center;
            z-index: 1;
        }

        .title {
            margin: 0;
            font-size: 28pt;
            font-weight: 700;
            letter-spacing: 1px;
            color: #13244a;
            font-family: 'Times New Roman', Georgia, serif;
        }

        .subtitle {
            margin: 8mm 0 0;
            font-size: 14pt;
            color: #42506a;
        }

        .name {
            margin: 6mm 0 0;
            font-size: 24pt;
            font-weight: 700;
            color: #0e1e44;
            word-wrap: break-word;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .course {
            margin: 5mm 0 0;
            font-size: 18pt;
            font-weight: 600;
            color: #13244a;
            word-wrap: break-word;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .issued {
            margin-top: 8mm;
            font-size: 12pt;
            color: #42506a;
        }

        .meta {
            margin-top: 18mm;
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .meta-block {
            display: table-cell;
            width: 33.3333%;
            text-align: center;
            vertical-align: top;
            font-size: 11pt;
            color: #42506a;
        }

        .line {
            width: 100%;
            height: 1px;
            background: #13244a;
            margin: 0 0 4mm;
        }

        .cert-number {
            position: absolute;
            bottom: 18mm;
            right: 22mm;
            font-size: 10pt;
            color: #6b7280;
        }

        .meta-label {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <img class="background" src="{{ $backgroundDataUri }}" alt="Certificate background">
        <div class="content">
            <h1 class="title">Certificate of Completion</h1>
            <p class="subtitle">This is to certify that</p>
            <div class="name">{{ $certificate->user->name }}</div>
            <p class="subtitle">has successfully completed</p>
            <div class="course">{{ $certificate->course->title }}</div>

            <div class="issued">Issued on {{ optional($certificate->issued_at)->format('F j, Y') }}</div>

            <div class="meta">
                <div class="meta-block">
                    <div class="line"></div>
                    <div class="meta-label">Instructor</div>
                    <div style="margin-top: 4mm; font-weight: 600; color: #13244a;">{{ $certificate->course->instructor?->name }}</div>
                </div>
                <div class="meta-block">
                    <div class="line"></div>
                    <div class="meta-label">Course ID</div>
                    <div style="margin-top: 4mm; font-weight: 600; color: #13244a;">{{ $certificate->course->id }}</div>
                </div>
                <div class="meta-block">
                    <div class="line"></div>
                    <div class="meta-label">Student ID</div>
                    <div style="margin-top: 4mm; font-weight: 600; color: #13244a;">{{ $certificate->user->id }}</div>
                </div>
            </div>

            <div class="cert-number">Certificate No: {{ $certificate->certificate_number }}</div>
        </div>
    </div>
</body>
</html>
