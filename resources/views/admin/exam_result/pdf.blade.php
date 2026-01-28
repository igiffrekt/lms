<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Vizsga eredmény - {{ $attempt->user->name ?? 'N/A' }}</title>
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
            font-size: 20px;
        }
        .header p {
            margin: 0;
            color: #666;
        }
        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary-box h3 {
            margin: 0 0 10px 0;
            color: #495057;
            font-size: 14px;
        }
        .summary-table {
            width: 100%;
        }
        .summary-table td {
            padding: 5px 0;
        }
        .summary-table td:first-child {
            color: #6c757d;
            width: 40%;
        }
        .result-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
        }
        .result-passed {
            background: #d4edda;
            color: #155724;
        }
        .result-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .score-box {
            text-align: center;
            padding: 15px;
            margin: 15px 0;
        }
        .score-value {
            font-size: 36px;
            font-weight: bold;
            color: {{ $attempt->passed ? '#28a745' : '#dc3545' }};
        }
        .question-card {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .question-header {
            background: #f8f9fa;
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .question-header.correct {
            background: #d4edda;
            border-left: 4px solid #28a745;
        }
        .question-header.incorrect {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
        }
        .question-body {
            padding: 10px;
        }
        .question-number {
            font-weight: bold;
            color: #495057;
        }
        .answer-option {
            margin: 5px 0;
            padding: 5px;
        }
        .answer-correct {
            color: #155724;
            font-weight: bold;
        }
        .answer-wrong {
            color: #721c24;
            text-decoration: line-through;
        }
        .answer-selected {
            background: #e9ecef;
            border-radius: 3px;
        }
        .explanation {
            background: #e7f3ff;
            border-left: 3px solid #0066cc;
            padding: 10px;
            margin-top: 10px;
            font-size: 11px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 10px;
        }
        .two-column {
            width: 100%;
        }
        .two-column td {
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $exam->title }}</h1>
        <p>Vizsga eredmény</p>
    </div>

    <table class="two-column">
        <tr>
            <td>
                <div class="summary-box">
                    <h3>Vizsgázó adatai</h3>
                    <table class="summary-table">
                        <tr>
                            <td>Név:</td>
                            <td><strong>{{ $attempt->user->name ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td>{{ $attempt->user->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>Csoport:</td>
                            <td>{{ $attempt->user->userGroup->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Kezdés:</td>
                            <td>{{ $attempt->started_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td>Befejezés:</td>
                            <td>{{ $attempt->completed_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Eltelt idő:</td>
                            <td>{{ $attempt->time_spent_seconds ? gmdate('H:i:s', $attempt->time_spent_seconds) : '-' }}</td>
                        </tr>
                    </table>
                </div>
            </td>
            <td>
                <div class="summary-box">
                    <h3>Eredmény</h3>
                    <div class="score-box">
                        <div class="score-value">{{ $attempt->score_percentage ?? 0 }}%</div>
                        <div class="result-badge {{ $attempt->passed ? 'result-passed' : 'result-failed' }}">
                            {{ $attempt->passed ? 'MEGFELELT' : 'NEM FELELT MEG' }}
                        </div>
                    </div>
                    <table class="summary-table">
                        <tr>
                            <td>Helyes válaszok:</td>
                            <td><strong style="color: #28a745;">{{ $attempt->correct_count }}</strong></td>
                        </tr>
                        <tr>
                            <td>Hibás válaszok:</td>
                            <td><strong style="color: #dc3545;">{{ $attempt->wrong_count }}</strong></td>
                        </tr>
                        <tr>
                            <td>Összes kérdés:</td>
                            <td><strong>{{ count($attempt->questions ?? []) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Minimum %:</td>
                            <td>{{ $exam->pass_percentage }}%</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <h2 style="color: #495057; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Kérdések és válaszok</h2>

    @foreach($questionsData as $data)
    <div class="question-card">
        <div class="question-header {{ $data['is_correct'] ? 'correct' : 'incorrect' }}">
            <span class="question-number">#{{ $data['index'] }}</span>
            {{ $data['question']->question }}
            <span style="float: right; color: {{ $data['is_correct'] ? '#28a745' : '#dc3545' }};">
                {{ $data['is_correct'] ? '✓ Helyes' : '✗ Hibás' }}
            </span>
        </div>
        <div class="question-body">
            @if($data['question']->type === 'mcq')
                @php
                    $options = $data['question']->options ?? [];
                    $correctAnswers = (array) $data['question']->correct_answer;
                    $userAnswers = (array) ($data['user_answer'] ?? []);
                @endphp
                @foreach($options as $key => $option)
                    @php
                        $isCorrect = in_array($key, $correctAnswers);
                        $isSelected = in_array($key, $userAnswers);
                    @endphp
                    <div class="answer-option {{ $isSelected ? 'answer-selected' : '' }}">
                        @if($isSelected && $isCorrect)
                            <span style="color: #28a745;">✓</span>
                        @elseif($isSelected && !$isCorrect)
                            <span style="color: #dc3545;">✗</span>
                        @elseif($isCorrect)
                            <span style="color: #28a745;">○</span>
                        @else
                            <span style="color: #999;">○</span>
                        @endif
                        <span class="{{ $isCorrect ? 'answer-correct' : '' }} {{ $isSelected && !$isCorrect ? 'answer-wrong' : '' }}">
                            {{ chr(65 + $key) }}. {{ $option }}
                        </span>
                    </div>
                @endforeach
            @elseif($data['question']->type === 'true_false')
                <p>
                    <strong>Válasz:</strong>
                    <span class="{{ $data['is_correct'] ? 'answer-correct' : 'answer-wrong' }}">
                        {{ $data['user_answer'] === 'true' || $data['user_answer'] === true ? 'Igaz' : 'Hamis' }}
                    </span>
                </p>
                @if(!$data['is_correct'])
                <p>
                    <strong>Helyes válasz:</strong>
                    <span class="answer-correct">
                        {{ $data['question']->correct_answer === 'true' || $data['question']->correct_answer === true ? 'Igaz' : 'Hamis' }}
                    </span>
                </p>
                @endif
            @elseif($data['question']->type === 'fill_blanks')
                @php
                    $userFills = (array) ($data['user_answer'] ?? []);
                    $correctFills = (array) $data['question']->correct_answer;
                @endphp
                @foreach($correctFills as $i => $correct)
                    <p>
                        <strong>Mező {{ $i + 1 }}:</strong>
                        <span class="{{ isset($userFills[$i]) && strtolower(trim($userFills[$i])) === strtolower(trim($correct)) ? 'answer-correct' : 'answer-wrong' }}">
                            {{ $userFills[$i] ?? '(üres)' }}
                        </span>
                        @if(!isset($userFills[$i]) || strtolower(trim($userFills[$i])) !== strtolower(trim($correct)))
                            <span class="answer-correct">(Helyes: {{ $correct }})</span>
                        @endif
                    </p>
                @endforeach
            @endif

            @if($data['question']->explanation_text)
                <div class="explanation">
                    <strong>Magyarázat:</strong> {{ $data['question']->explanation_text }}
                </div>
            @endif
        </div>
    </div>
    @endforeach

    <div class="footer">
        <p>Generálva: {{ now()->format('Y-m-d H:i:s') }} | {{ get_settings('system_title') ?? 'Academy LMS' }}</p>
    </div>
</body>
</html>
