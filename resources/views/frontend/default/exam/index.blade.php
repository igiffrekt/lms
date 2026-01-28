@extends('layouts.default')
@push('title', get_phrase('Vizsgak'))
@push('meta')@endpush
@push('css')
<style>
.exam-card {
    transition: all 0.3s ease;
    border: none;
}
.exam-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
.exam-type-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
.attempt-status-passed {
    color: #198754;
}
.attempt-status-failed {
    color: #dc3545;
}
.attempt-status-in_progress {
    color: #ffc107;
}
</style>
@endpush
@section('content')
    <!------------ Student Exams Area Start ------------>
    <section class="course-content py-5">
        <div class="container">
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="g-title">{{ get_phrase('Vizsgak') }}</h2>
                    <p class="text-muted">{{ get_phrase('Inditsd el a vizsgaidat es kovetesd az eredmenyeidet') }}</p>
                </div>
            </div>

            <!-- Scheduled Exams Section -->
            <div class="row mb-5">
                <div class="col-12">
                    <h4 class="g-title mb-4">
                        <i class="fi-rr-calendar-clock text-primary me-2"></i>
                        {{ get_phrase('Aktiv vizsgak') }}
                    </h4>

                    @if($scheduledExams->count() > 0)
                        <div class="row">
                            @foreach($scheduledExams as $exam)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card exam-card shadow-sm h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5 class="card-title mb-0">{{ $exam->title }}</h5>
                                                <span class="badge {{ $exam->type === 'retake' ? 'bg-warning' : 'bg-primary' }} exam-type-badge">
                                                    {{ $exam->type === 'retake' ? get_phrase('Potvizsga') : get_phrase('Vizsga') }}
                                                </span>
                                            </div>

                                            @if($exam->description)
                                                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($exam->description, 100) }}</p>
                                            @endif

                                            <ul class="list-unstyled mb-3">
                                                <li class="mb-2">
                                                    <i class="fi-rr-interrogation text-secondary me-2"></i>
                                                    <strong>{{ $exam->num_questions }}</strong> {{ get_phrase('kerdes') }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fi-rr-clock text-secondary me-2"></i>
                                                    <strong>{{ $exam->duration_minutes }}</strong> {{ get_phrase('perc') }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fi-rr-diploma text-secondary me-2"></i>
                                                    {{ get_phrase('Atmenesi kuszob') }}: <strong>{{ $exam->pass_percentage }}%</strong>
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fi-rr-refresh text-secondary me-2"></i>
                                                    {{ get_phrase('Max probalkozas') }}: <strong>{{ $exam->max_attempts }}</strong>
                                                </li>
                                            </ul>

                                            @if($exam->starts_at || $exam->ends_at)
                                                <div class="border-top pt-3 mb-3">
                                                    @if($exam->starts_at)
                                                        <small class="text-muted d-block">
                                                            <i class="fi-rr-calendar me-1"></i>
                                                            {{ get_phrase('Kezdet') }}: {{ $exam->starts_at->format('Y.m.d H:i') }}
                                                        </small>
                                                    @endif
                                                    @if($exam->ends_at)
                                                        <small class="text-muted d-block">
                                                            <i class="fi-rr-calendar-exclamation me-1"></i>
                                                            {{ get_phrase('Vege') }}: {{ $exam->ends_at->format('Y.m.d H:i') }}
                                                        </small>
                                                    @endif
                                                </div>
                                            @endif

                                            <a href="{{ route('student.exam.show', $exam->id) }}" class="btn btn-primary w-100">
                                                <i class="fi-rr-play me-1"></i>
                                                {{ get_phrase('Vizsga inditasa') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="fi-rr-calendar-clock fs-1 text-muted mb-3"></i>
                                <h5 class="mb-2">{{ get_phrase('Nincs aktiv vizsga') }}</h5>
                                <p class="text-muted mb-0">{{ get_phrase('Jelenleg nincs elerheto vizsga. Nezzd meg kesobb!') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Practice Exams Section (VIZ-21) -->
            <div class="row mb-5">
                <div class="col-12">
                    <h4 class="g-title mb-4">
                        <i class="fi-rr-book-open-reader text-success me-2"></i>
                        {{ get_phrase('Gyakorlo vizsgak') }}
                    </h4>

                    @if($practiceExams->count() > 0)
                        <div class="row">
                            @foreach($practiceExams as $exam)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card exam-card shadow-sm h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5 class="card-title mb-0">{{ $exam->title }}</h5>
                                                <span class="badge bg-success exam-type-badge">
                                                    {{ get_phrase('Gyakorlas') }}
                                                </span>
                                            </div>

                                            @if($exam->description)
                                                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($exam->description, 100) }}</p>
                                            @endif

                                            <ul class="list-unstyled mb-3">
                                                <li class="mb-2">
                                                    <i class="fi-rr-interrogation text-secondary me-2"></i>
                                                    <strong>{{ $exam->num_questions }}</strong> {{ get_phrase('kerdes') }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fi-rr-clock text-secondary me-2"></i>
                                                    <strong>{{ $exam->duration_minutes }}</strong> {{ get_phrase('perc') }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fi-rr-infinity text-secondary me-2"></i>
                                                    {{ get_phrase('Korlatan probalkozas') }}
                                                </li>
                                            </ul>

                                            <a href="{{ route('student.exam.show', $exam->id) }}" class="btn btn-success w-100">
                                                <i class="fi-rr-book-open-reader me-1"></i>
                                                {{ get_phrase('Gyakorlas inditasa') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="fi-rr-book-open-reader fs-1 text-muted mb-3"></i>
                                <h5 class="mb-2">{{ get_phrase('Nincs gyakorlo vizsga') }}</h5>
                                <p class="text-muted mb-0">{{ get_phrase('Jelenleg nincs elerheto gyakorlo vizsga.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Attempts Section -->
            <div class="row">
                <div class="col-12">
                    <h4 class="g-title mb-4">
                        <i class="fi-rr-time-past text-info me-2"></i>
                        {{ get_phrase('Korabbi vizsgaim') }}
                    </h4>

                    @if($myAttempts->count() > 0)
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>{{ get_phrase('Vizsga') }}</th>
                                                <th>{{ get_phrase('Tipus') }}</th>
                                                <th>{{ get_phrase('Datum') }}</th>
                                                <th>{{ get_phrase('Idotartam') }}</th>
                                                <th>{{ get_phrase('Eredmeny') }}</th>
                                                <th>{{ get_phrase('Statusz') }}</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myAttempts as $attempt)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $attempt->exam->title ?? 'N/A' }}</strong>
                                                    </td>
                                                    <td>
                                                        @if($attempt->exam)
                                                            <span class="badge {{ $attempt->exam->type === 'practice' ? 'bg-success' : ($attempt->exam->type === 'retake' ? 'bg-warning' : 'bg-primary') }} exam-type-badge">
                                                                {{ $attempt->exam->type === 'practice' ? get_phrase('Gyakorlas') : ($attempt->exam->type === 'retake' ? get_phrase('Potvizsga') : get_phrase('Vizsga')) }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $attempt->started_at->format('Y.m.d H:i') }}</td>
                                                    <td>{{ $attempt->duration_formatted }}</td>
                                                    <td>
                                                        @if($attempt->status !== 'in_progress')
                                                            <strong>{{ $attempt->score_percentage }}%</strong>
                                                            <small class="text-muted">({{ $attempt->correct_count }}/{{ count($attempt->questions) }})</small>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($attempt->status === 'in_progress')
                                                            <span class="badge bg-warning">{{ get_phrase('Folyamatban') }}</span>
                                                        @elseif($attempt->status === 'timed_out')
                                                            <span class="badge bg-secondary">{{ get_phrase('Idotullepes') }}</span>
                                                        @elseif($attempt->passed)
                                                            <span class="badge bg-success">{{ get_phrase('Sikeres') }}</span>
                                                        @else
                                                            <span class="badge bg-danger">{{ get_phrase('Sikertelen') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($attempt->status === 'in_progress')
                                                            <a href="{{ route('student.exam.take', ['id' => $attempt->exam_id, 'attempt' => $attempt->id]) }}" class="btn btn-sm btn-warning">
                                                                <i class="fi-rr-play"></i>
                                                                {{ get_phrase('Folytatas') }}
                                                            </a>
                                                        @else
                                                            <a href="{{ route('student.exam.result', ['id' => $attempt->exam_id, 'attempt' => $attempt->id]) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="fi-rr-eye"></i>
                                                                {{ get_phrase('Reszletek') }}
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="fi-rr-time-past fs-1 text-muted mb-3"></i>
                                <h5 class="mb-2">{{ get_phrase('Nincs korabbi vizsga') }}</h5>
                                <p class="text-muted mb-0">{{ get_phrase('Meg nem teljesitettel vizsgat. Kezdj hozza fent!') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!------------ Student Exams Area End ------------>
@endsection
@push('js')@endpush
