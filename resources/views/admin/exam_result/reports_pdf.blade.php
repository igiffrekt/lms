<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Vizsga Riport</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #754ffe;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #754ffe;
            margin: 0 0 5px 0;
            font-size: 22px;
        }
        .header p {
            margin: 0;
            color: #666;
        }
        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .stat-grid td {
            padding: 15px;
            text-align: center;
            border: 1px solid #dee2e6;
        }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #754ffe;
        }
        .stat-value.success { color: #28a745; }
        .stat-value.danger { color: #dc3545; }
        .stat-label {
            font-size: 11px;
            color: #6c757d;
            margin-top: 5px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Vizsga Riport</h1>
        <p>
            @if($exam)
                {{ $exam->title }}
            @else
                Minden vizsga
            @endif
        </p>
        <p style="font-size: 11px; color: #999;">
            {{ $dateFrom->format('Y-m-d') }} - {{ $dateTo->format('Y-m-d') }}
        </p>
    </div>

    <div class="summary-box">
        <h3 style="margin-top: 0; color: #495057;">Összesítő statisztikák</h3>
        <table class="stat-grid">
            <tr>
                <td>
                    <div class="stat-value">{{ number_format($stats['total']) }}</div>
                    <div class="stat-label">Összes vizsgázás</div>
                </td>
                <td>
                    <div class="stat-value success">{{ number_format($stats['passed']) }}</div>
                    <div class="stat-label">Sikeres</div>
                </td>
                <td>
                    <div class="stat-value danger">{{ number_format($stats['total'] - $stats['passed']) }}</div>
                    <div class="stat-label">Sikertelen</div>
                </td>
                <td>
                    <div class="stat-value">{{ $stats['total'] > 0 ? round(($stats['passed'] / $stats['total']) * 100, 1) : 0 }}%</div>
                    <div class="stat-label">Sikerességi ráta</div>
                </td>
                <td>
                    <div class="stat-value">{{ $stats['avgScore'] }}%</div>
                    <div class="stat-label">Átlag pontszám</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Generálva: {{ now()->format('Y-m-d H:i:s') }} | {{ get_settings('system_title') ?? 'Academy LMS' }}</p>
    </div>
</body>
</html>
