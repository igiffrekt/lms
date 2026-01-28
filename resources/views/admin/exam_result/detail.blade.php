@extends('admin.init')

@section('content')
<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between flex-wrap align-items-center">
                <div class="d-flex align-items-center">
                    <h4>Vizsga részletek - {{ $attempt->user->name ?? 'N/A' }}</h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.exam_result.pdf', [$exam->id, $attempt->id]) }}" class="btn btn-danger btn-sm" target="_blank">
                        <i class="fa fa-file-pdf me-1"></i> PDF letöltés
                    </a>
                    <a href="{{ route('admin.exam_result.index', $exam->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Vissza az eredményekhez
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attempt Summary -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Vizsgázó adatai</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" width="40%">Név:</td>
                        <td><strong>{{ $attempt->user->name ?? 'N/A' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email:</td>
                        <td>{{ $attempt->user->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Csoport:</td>
                        <td>{{ $attempt->user->userGroup->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kezdés:</td>
                        <td>{{ $attempt->started_at?->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Befejezés:</td>
                        <td>{{ $attempt->completed_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Eltelt idő:</td>
                        <td>{{ $attempt->time_spent_seconds ? gmdate('H:i:s', $attempt->time_spent_seconds) : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Eredmény</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="display-4 {{ $attempt->passed ? 'text-success' : 'text-danger' }}">
                        {{ $attempt->score_percentage ?? 0 }}%
                    </div>
                    @if($attempt->passed === true)
                        <span class="badge bg-success fs-6">MEGFELELT</span>
                    @elseif($attempt->passed === false)
                        <span class="badge bg-danger fs-6">NEM FELELT MEG</span>
                    @else
                        <span class="badge bg-secondary fs-6">FOLYAMATBAN</span>
                    @endif
                </div>

                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-success">{{ $attempt->correct_count }}</h4>
                        <small class="text-muted">Helyes</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger">{{ $attempt->wrong_count }}</h4>
                        <small class="text-muted">Hibás</small>
                    </div>
                    <div class="col-4">
                        <h4>{{ count($attempt->questions ?? []) }}</h4>
                        <small class="text-muted">Összes</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Questions Detail -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Kérdések és válaszok</h5>
    </div>
    <div class="card-body">
        @forelse($questionsData as $data)
        <div class="border rounded mb-3 p-3 {{ $data['is_correct'] ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' }}">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="mb-0">
                    <span class="badge {{ $data['is_correct'] ? 'bg-success' : 'bg-danger' }} me-2">
                        {{ $data['index'] }}
                    </span>
                    {{ $data['question']->question }}
                </h6>
                <span class="badge bg-secondary">{{ strtoupper($data['question']->type) }}</span>
            </div>

            @if($data['question']->type === 'mcq')
                <div class="ms-4">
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
                        <div class="mb-1">
                            @if($isSelected && $isCorrect)
                                <i class="fa fa-check-circle text-success me-1"></i>
                            @elseif($isSelected && !$isCorrect)
                                <i class="fa fa-times-circle text-danger me-1"></i>
                            @elseif(!$isSelected && $isCorrect)
                                <i class="fa fa-circle text-success me-1"></i>
                            @else
                                <i class="fa fa-circle-o text-muted me-1"></i>
                            @endif
                            <span class="{{ $isCorrect ? 'text-success fw-bold' : '' }} {{ $isSelected && !$isCorrect ? 'text-danger text-decoration-line-through' : '' }}">
                                {{ chr(65 + $key) }}. {{ $option }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @elseif($data['question']->type === 'true_false')
                <div class="ms-4">
                    <p>
                        <strong>Felhasználó válasza:</strong>
                        <span class="{{ $data['is_correct'] ? 'text-success' : 'text-danger' }}">
                            {{ $data['user_answer'] === 'true' || $data['user_answer'] === true ? 'Igaz' : 'Hamis' }}
                        </span>
                    </p>
                    <p>
                        <strong>Helyes válasz:</strong>
                        <span class="text-success">
                            {{ $data['question']->correct_answer === 'true' || $data['question']->correct_answer === true ? 'Igaz' : 'Hamis' }}
                        </span>
                    </p>
                </div>
            @elseif($data['question']->type === 'fill_blanks')
                <div class="ms-4">
                    @php
                        $userFills = (array) ($data['user_answer'] ?? []);
                        $correctFills = (array) $data['question']->correct_answer;
                    @endphp
                    @foreach($correctFills as $i => $correct)
                        <div class="mb-1">
                            <strong>Mező {{ $i + 1 }}:</strong>
                            <span class="{{ isset($userFills[$i]) && strtolower(trim($userFills[$i])) === strtolower(trim($correct)) ? 'text-success' : 'text-danger' }}">
                                {{ $userFills[$i] ?? '(üres)' }}
                            </span>
                            @if(!isset($userFills[$i]) || strtolower(trim($userFills[$i])) !== strtolower(trim($correct)))
                                <span class="text-success ms-2">(Helyes: {{ $correct }})</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if($data['question']->explanation_text)
                <div class="mt-2 ms-4 p-2 bg-light rounded">
                    <small class="text-muted">
                        <i class="fa fa-info-circle me-1"></i>
                        <strong>Magyarázat:</strong> {{ $data['question']->explanation_text }}
                    </small>
                </div>
            @endif
        </div>
        @empty
        <div class="text-center py-4">
            <p class="text-muted">Nincsenek kérdések ehhez a próbálkozáshoz.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- User Comments -->
@if($attempt->comments && $attempt->comments->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Vizsgázó megjegyzései</h5>
    </div>
    <div class="card-body">
        @foreach($attempt->comments as $comment)
        <div class="border-bottom pb-2 mb-2">
            <p class="mb-1">{{ $comment->comment }}</p>
            <small class="text-muted">
                Kérdés #{{ array_search($comment->exam_question_id, $attempt->questions) + 1 ?? '?' }}
                - {{ $comment->created_at->format('Y-m-d H:i') }}
            </small>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
