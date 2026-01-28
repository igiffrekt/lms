@extends('layouts.default')
@push('title', $exam->title . ' - ' . get_phrase('Eredmeny'))
@push('meta')@endpush
@push('css')
<style>
.result-card {
    border: none;
    border-radius: 16px;
}
.result-icon {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.result-icon.passed {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
}
.result-icon.failed {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
}
.result-icon i {
    font-size: 48px;
}
.score-circle {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border: 8px solid;
}
.score-circle.passed {
    border-color: #198754;
    color: #198754;
}
.score-circle.failed {
    border-color: #dc3545;
    color: #dc3545;
}
.score-circle .percentage {
    font-size: 2.5rem;
    font-weight: bold;
    line-height: 1;
}
.score-circle .label {
    font-size: 0.875rem;
    opacity: 0.8;
}
.stat-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 16px;
    text-align: center;
}
.stat-card .value {
    font-size: 1.5rem;
    font-weight: bold;
}
.stat-card .label {
    font-size: 0.875rem;
    color: #6c757d;
}
</style>
@endpush
@section('content')
    <!------------ Exam Result Area Start ------------>
    <section class="course-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Result Card -->
                    <div class="card result-card shadow-sm mb-4">
                        <div class="card-body p-5 text-center">
                            <!-- Result Icon -->
                            <div class="result-icon {{ $attempt->passed ? 'passed' : 'failed' }}">
                                @if($attempt->passed)
                                    <i class="fi-rr-trophy"></i>
                                @else
                                    <i class="fi-rr-sad"></i>
                                @endif
                            </div>

                            <!-- Result Message -->
                            @if($attempt->passed)
                                <h2 class="text-success mb-3">{{ get_phrase('Gratulalok! Sikeresen teljesitetted a vizsgat!') }}</h2>
                            @else
                                <h2 class="text-danger mb-3">{{ get_phrase('Sajnos nem sikerult. Probald ujra!') }}</h2>
                            @endif

                            <p class="text-muted mb-4">{{ $exam->title }}</p>

                            <!-- Score Circle -->
                            <div class="score-circle {{ $attempt->passed ? 'passed' : 'failed' }}">
                                <span class="percentage">{{ number_format($attempt->score_percentage, 0) }}%</span>
                                <span class="label">{{ get_phrase('eredmeny') }}</span>
                            </div>

                            <!-- Status Badge -->
                            @if($attempt->status === 'timed_out')
                                <div class="alert alert-warning d-inline-block mb-4">
                                    <i class="fi-rr-clock me-2"></i>
                                    {{ get_phrase('A vizsga idotullepes miatt automatikusan beadasra kerult.') }}
                                </div>
                            @endif

                            <!-- Stats Row -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="value text-success">{{ $attempt->correct_count }}</div>
                                        <div class="label">{{ get_phrase('Helyes') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="value text-danger">{{ $attempt->wrong_count }}</div>
                                        <div class="label">{{ get_phrase('Hibas') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="value">{{ count($attempt->questions) }}</div>
                                        <div class="label">{{ get_phrase('Osszes kerdes') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="stat-card">
                                        <div class="value">{{ $attempt->duration_formatted }}</div>
                                        <div class="label">{{ get_phrase('Eltelt ido') }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pass Threshold Info -->
                            <div class="mb-4">
                                <p class="mb-0 text-muted">
                                    {{ get_phrase('Atmenesi szint') }}: <strong>{{ $exam->pass_percentage }}%</strong>
                                    @if($attempt->passed && $exam->credit_points > 0)
                                        <span class="badge bg-success ms-2">
                                            <i class="fi-rr-star me-1"></i>
                                            +{{ $exam->credit_points }} {{ get_phrase('kreditpont') }}
                                        </span>
                                    @endif
                                </p>
                            </div>

                            <hr>

                            <!-- Action Buttons -->
                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                <a href="{{ route('student.exam.index') }}" class="btn btn-outline-primary">
                                    <i class="fi-rr-arrow-left me-1"></i>
                                    {{ get_phrase('Vissza a vizsgakhoz') }}
                                </a>

                                @if($showSolutions ?? false)
                                    <a href="{{ route('student.exam.solutions', ['id' => $exam->id, 'attempt' => $attempt->id]) }}" class="btn btn-info">
                                        <i class="fi-rr-eye me-1"></i>
                                        {{ get_phrase('Megoldasok megtekintese') }}
                                    </a>
                                @endif

                                @if(!$attempt->passed)
                                    @php
                                        $attemptCount = \App\Models\ExamAttempt::where('exam_id', $exam->id)
                                            ->where('user_id', auth()->id())
                                            ->whereIn('status', ['completed', 'timed_out'])
                                            ->count();
                                        $canRetry = $attemptCount < $exam->max_attempts || $exam->type === 'practice';
                                    @endphp
                                    @if($canRetry)
                                        <a href="{{ route('student.exam.show', $exam->id) }}" class="btn btn-primary">
                                            <i class="fi-rr-refresh me-1"></i>
                                            {{ get_phrase('Ujra probalom') }}
                                        </a>
                                    @else
                                        <span class="btn btn-secondary disabled">
                                            {{ get_phrase('Nincs tobb probalkozas') }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info Card -->
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3">{{ get_phrase('Reszletek') }}</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2">
                                            <i class="fi-rr-calendar text-primary me-2"></i>
                                            {{ get_phrase('Kezdes') }}: {{ $attempt->started_at->format('Y.m.d H:i') }}
                                        </li>
                                        <li class="mb-2">
                                            <i class="fi-rr-calendar-check text-primary me-2"></i>
                                            {{ get_phrase('Befejezes') }}: {{ $attempt->completed_at->format('Y.m.d H:i') }}
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2">
                                            <i class="fi-rr-document text-primary me-2"></i>
                                            {{ get_phrase('Vizsga tipusa') }}:
                                            <span class="badge {{ $exam->type === 'practice' ? 'bg-success' : ($exam->type === 'retake' ? 'bg-warning' : 'bg-primary') }}">
                                                {{ $exam->type === 'practice' ? get_phrase('Gyakorlas') : ($exam->type === 'retake' ? get_phrase('Potvizsga') : get_phrase('Vizsga')) }}
                                            </span>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fi-rr-clock text-primary me-2"></i>
                                            {{ get_phrase('Idokorlat') }}: {{ $exam->duration_minutes }} {{ get_phrase('perc') }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            @if($exam->show_solutions !== 'never')
                                <hr>
                                <p class="text-muted small mb-0">
                                    <i class="fi-rr-info me-1"></i>
                                    @if($showSolutions ?? false)
                                        {{ get_phrase('A helyes megoldasok megtekinthetok.') }}
                                    @elseif($exam->show_solutions === 'immediately')
                                        {{ get_phrase('A helyes megoldasok megtekinthetok.') }}
                                    @elseif($exam->show_solutions === 'after_close')
                                        {{ get_phrase('A helyes megoldasok a vizsga lezarasa utan lesznek megtekinthetok.') }}
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ Exam Result Area End ------------>
@endsection
@push('js')@endpush
