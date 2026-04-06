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
            width: 100%;
            height: 100%;
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #13244a;
        }

        .certificate {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        .background {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .content {
            position: absolute;
            inset: 0;
            padding: 70px 80px 55px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .title {
            margin: 0;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #13244a;
        }

        .subtitle {
            margin: 18px 0 0;
            font-size: 18px;
            color: #42506a;
        }

        .name {
            margin: 18px 0 0;
            font-size: 30px;
            font-weight: 700;
            color: #0e1e44;
        }

        .course {
            margin: 10px 0 0;
            font-size: 24px;
            font-weight: 600;
            color: #13244a;
        }

        .meta {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            width: 100%;
            font-size: 14px;
            color: #42506a;
        }

        .meta-block {
            width: 30%;
            text-align: center;
        }

        .line {
            width: 100%;
            height: 1px;
            background: #13244a;
            margin-bottom: 10px;
        }

        .cert-number {
            position: absolute;
            bottom: 45px;
            right: 70px;
            font-size: 12px;
            color: #6b7280;
        }

        .logo-badge {
            position: absolute;
            top: 85px;
            left: 95px;
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: 4px solid rgba(255,255,255,0.85);
            box-shadow: 0 0 0 2px rgba(19,36,74,0.25);
            background: rgba(255,255,255,0.15);
        }

        .issued {
            margin-top: 24px;
            font-size: 16px;
            color: #42506a;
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
                    <div>Instructor</div>
                    <div style="margin-top: 6px; font-weight: 600; color: #13244a;">{{ $certificate->course->instructor?->name }}</div>
                </div>
                <div class="meta-block">
                    <div class="line"></div>
                    <div>Course ID</div>
                    <div style="margin-top: 6px; font-weight: 600; color: #13244a;">{{ $certificate->course->id }}</div>
                </div>
                <div class="meta-block">
                    <div class="line"></div>
                    <div>Student ID</div>
                    <div style="margin-top: 6px; font-weight: 600; color: #13244a;">{{ $certificate->user->id }}</div>
                </div>
            </div>

            <div class="cert-number">Certificate No: {{ $certificate->certificate_number }}</div>
        </div>
    </div>
</body>
</html>
