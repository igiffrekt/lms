<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizsga meghívó</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #754ffe;
            margin: 0;
            font-size: 24px;
        }
        .content h2 {
            color: #333;
            font-size: 20px;
            margin-bottom: 20px;
        }
        .exam-details {
            background-color: #f8f9fa;
            border-left: 4px solid #754ffe;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .exam-details ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .exam-details li {
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .exam-details li:last-child {
            border-bottom: none;
        }
        .exam-details strong {
            color: #495057;
            display: inline-block;
            min-width: 140px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #754ffe 0%, #9b7dff 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
        }
        .btn:hover {
            background: linear-gradient(135deg, #6040d4 0%, #8a6cee 100%);
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>{{ get_settings('system_title') ?? 'Academy LMS' }}</h1>
        </div>

        <div class="content">
            <h2>Vizsga meghívó</h2>

            <p>Kedves {{ $user->name }}!</p>

            <p>Új vizsgára lettél meghívva. Kérjük, tekintsd át az alábbi részleteket:</p>

            <div class="exam-details">
                <ul>
                    <li>
                        <strong>Vizsga neve:</strong>
                        {{ $exam->title }}
                    </li>
                    @if($exam->description)
                    <li>
                        <strong>Leírás:</strong>
                        {{ $exam->description }}
                    </li>
                    @endif
                    @if($exam->starts_at)
                    <li>
                        <strong>Kezdés:</strong>
                        {{ $exam->starts_at->format('Y. m. d. H:i') }}
                    </li>
                    @endif
                    @if($exam->ends_at)
                    <li>
                        <strong>Befejezés:</strong>
                        {{ $exam->ends_at->format('Y. m. d. H:i') }}
                    </li>
                    @endif
                    <li>
                        <strong>Időtartam:</strong>
                        {{ $exam->duration_minutes }} perc
                    </li>
                    <li>
                        <strong>Kérdések száma:</strong>
                        {{ $exam->num_questions }} kérdés
                    </li>
                    <li>
                        <strong>Sikeres vizsga:</strong>
                        {{ $exam->pass_percentage }}%
                    </li>
                    <li>
                        <strong>Próbálkozások:</strong>
                        {{ $exam->max_attempts }} alkalommal
                    </li>
                </ul>
            </div>

            <p>A vizsgát a kezdési időpont után éred el a rendszerben.</p>

            <p style="text-align: center;">
                <a href="{{ route('student.exam.index') }}" class="btn">
                    Vizsgáim megtekintése
                </a>
            </p>

            <p>Sok sikert a vizsgához!</p>
        </div>

        <div class="footer">
            <p>Ez egy automatikus értesítés a {{ get_settings('system_title') ?? 'Academy LMS' }} rendszerből.</p>
            <p>Kérjük, ne válaszolj erre az emailre.</p>
        </div>
    </div>
</body>
</html>
