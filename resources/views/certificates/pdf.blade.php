<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ get_phrase('Certificate') }} - {{ $student_name }}</title>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background: #ffffff;
            color: #333333;
        }

        /* Certificate container */
        .certificate {
            width: 100%;
            height: 100%;
            padding: 30px;
            position: relative;
        }

        /* Outer border */
        .certificate-border {
            border: 3px solid #1a365d;
            padding: 20px;
            height: calc(100% - 60px);
            position: relative;
        }

        /* Inner border */
        .certificate-inner {
            border: 1px solid #c9a227;
            padding: 30px 50px;
            height: 100%;
            text-align: center;
            position: relative;
        }

        /* Header section */
        .certificate-header {
            margin-bottom: 20px;
        }

        .certificate-title {
            font-size: 42px;
            font-weight: bold;
            color: #1a365d;
            text-transform: uppercase;
            letter-spacing: 8px;
            margin-bottom: 5px;
        }

        .certificate-subtitle {
            font-size: 16px;
            color: #666666;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* Decorative line */
        .decorative-line {
            width: 200px;
            height: 2px;
            background: linear-gradient(to right, transparent, #c9a227, transparent);
            margin: 15px auto;
        }

        /* Main content */
        .certificate-body {
            margin: 20px 0;
        }

        .presented-to {
            font-size: 14px;
            color: #666666;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .student-name {
            font-size: 36px;
            font-weight: bold;
            color: #1a365d;
            margin-bottom: 20px;
            font-style: italic;
        }

        .completion-text {
            font-size: 14px;
            color: #555555;
            line-height: 1.8;
            max-width: 600px;
            margin: 0 auto 15px;
        }

        .course-title {
            font-size: 22px;
            font-weight: bold;
            color: #333333;
            margin: 15px 0;
            padding: 10px 20px;
            background: #f8f9fa;
            border-left: 4px solid #c9a227;
            display: inline-block;
        }

        /* Details section */
        .certificate-details {
            margin-top: 20px;
        }

        .details-row {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 15px;
        }

        .detail-item {
            text-align: center;
        }

        .detail-label {
            font-size: 10px;
            color: #888888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .detail-value {
            font-size: 14px;
            color: #333333;
            font-weight: bold;
            margin-top: 3px;
        }

        /* Footer section */
        .certificate-footer {
            position: absolute;
            bottom: 30px;
            left: 50px;
            right: 50px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .signature-section {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            border-top: 1px solid #333333;
            margin-bottom: 5px;
        }

        .signature-label {
            font-size: 10px;
            color: #666666;
        }

        .qr-section {
            text-align: center;
        }

        .qr-code {
            width: 80px;
            height: 80px;
        }

        .qr-label {
            font-size: 8px;
            color: #888888;
            margin-top: 3px;
        }

        .certificate-id-section {
            text-align: center;
            width: 200px;
        }

        .certificate-id {
            font-size: 10px;
            color: #888888;
        }

        .certificate-id-value {
            font-size: 11px;
            font-weight: bold;
            color: #333333;
            font-family: monospace;
        }

        /* Watermark/logo placeholder */
        .logo-placeholder {
            position: absolute;
            top: 20px;
            right: 30px;
            width: 80px;
            height: 80px;
            opacity: 0.15;
        }

        /* Table-based layout for DOMPDF compatibility */
        .footer-table {
            width: 100%;
            position: absolute;
            bottom: 30px;
            left: 0;
            padding: 0 50px;
        }

        .footer-table td {
            vertical-align: bottom;
        }

        .footer-left {
            text-align: left;
            width: 33%;
        }

        .footer-center {
            text-align: center;
            width: 34%;
        }

        .footer-right {
            text-align: right;
            width: 33%;
        }

        /* Details table for DOMPDF */
        .details-table {
            width: 100%;
            margin-top: 15px;
        }

        .details-table td {
            text-align: center;
            padding: 5px 15px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="certificate-border">
            <div class="certificate-inner">
                <!-- Header -->
                <div class="certificate-header">
                    <h1 class="certificate-title">{{ get_phrase('Tanusitvany') }}</h1>
                    <p class="certificate-subtitle">{{ get_phrase('Certificate of Completion') }}</p>
                    <div class="decorative-line"></div>
                </div>

                <!-- Body -->
                <div class="certificate-body">
                    <p class="presented-to">{{ get_phrase('Ezt a tanusitvanyt kapta') }}</p>
                    <h2 class="student-name">{{ $student_name }}</h2>

                    <p class="completion-text">
                        {{ get_phrase('A felsorolt tanfolyam sikeres elvegzeseert') }}:
                    </p>

                    <div class="course-title">{{ $course_title }}</div>

                    <!-- Details -->
                    <div class="certificate-details">
                        <table class="details-table">
                            <tr>
                                <td>
                                    <div class="detail-label">{{ get_phrase('Befejezve') }}</div>
                                    <div class="detail-value">{{ $completion_date }}</div>
                                </td>
                                <td>
                                    <div class="detail-label">{{ get_phrase('Idotartam') }}</div>
                                    <div class="detail-value">{{ $course_duration }}</div>
                                </td>
                                <td>
                                    <div class="detail-label">{{ get_phrase('Leckek szama') }}</div>
                                    <div class="detail-value">{{ $number_of_lessons }}</div>
                                </td>
                                @if($instructor_names)
                                <td>
                                    <div class="detail-label">{{ get_phrase('Oktato') }}</div>
                                    <div class="detail-value">{{ $instructor_names }}</div>
                                </td>
                                @endif
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Footer -->
                <table class="footer-table">
                    <tr>
                        <td class="footer-left">
                            <div class="signature-section">
                                <div class="signature-line"></div>
                                <div class="signature-label">{{ get_phrase('Alairás') }}</div>
                            </div>
                        </td>
                        <td class="footer-center">
                            <div class="qr-section">
                                <div class="qr-code">{!! $qr_code !!}</div>
                                <div class="qr-label">{{ get_phrase('Szkenneld a hitelesiteshez') }}</div>
                            </div>
                        </td>
                        <td class="footer-right">
                            <div class="certificate-id-section">
                                <div class="certificate-id">{{ get_phrase('Tanusitvany azonosito') }}</div>
                                <div class="certificate-id-value">{{ $certificate_id }}</div>
                                <div class="certificate-id" style="margin-top: 10px;">{{ get_phrase('Letoltve') }}: {{ $download_date }}</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
