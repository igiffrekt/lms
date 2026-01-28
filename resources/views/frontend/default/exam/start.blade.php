@extends('layouts.default')
@push('title', $exam->title)
@push('meta')@endpush
@push('css')
<style>
.exam-info-card {
    border-left: 4px solid #0d6efd;
}
.exam-info-card.practice {
    border-left-color: #198754;
}
.exam-info-card.retake {
    border-left-color: #ffc107;
}
.instruction-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}
.instruction-item:last-child {
    border-bottom: none;
}
.instruction-item i {
    width: 24px;
}
</style>
@endpush
@section('content')
    <!------------ Exam Start Page Area Start ------------>
    <section class="course-content py-5">
        <div class="container">
            <!-- Back Button -->
            <div class="row mb-4">
                <div class="col-12">
                    <a href="{{ route('student.exam.index') }}" class="btn btn-outline-secondary">
                        <i class="fi-rr-arrow-left me-1"></i>
                        {{ get_phrase('Vissza a vizsgakhoz') }}
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Exam Info -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm exam-info-card {{ $exam->type }} mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h2 class="card-title mb-0">{{ $exam->title }}</h2>
                                <span class="badge {{ $exam->type === 'practice' ? 'bg-success' : ($exam->type === 'retake' ? 'bg-warning' : 'bg-primary') }} fs-6">
                                    {{ $exam->type === 'practice' ? get_phrase('Gyakorlas') : ($exam->type === 'retake' ? get_phrase('Potvizsga') : get_phrase('Vizsga')) }}
                                </span>
                            </div>

                            @if($exam->description)
                                <p class="text-muted mb-4">{{ $exam->description }}</p>
                            @endif

                            <!-- Exam Details -->
                            <h5 class="mb-3">{{ get_phrase('Vizsga reszletei') }}</h5>
                            <div class="instruction-item d-flex align-items-center">
                                <i class="fi-rr-interrogation text-primary me-3"></i>
                                <div>
                                    <strong>{{ get_phrase('Kerdesek szama') }}:</strong>
                                    <span class="ms-2">{{ $exam->num_questions }} {{ get_phrase('kerdes') }}</span>
                                </div>
                            </div>
                            <div class="instruction-item d-flex align-items-center">
                                <i class="fi-rr-clock text-primary me-3"></i>
                                <div>
                                    <strong>{{ get_phrase('Idokorlat') }}:</strong>
                                    <span class="ms-2">{{ $exam->duration_minutes }} {{ get_phrase('perc') }}</span>
                                </div>
                            </div>
                            <div class="instruction-item d-flex align-items-center">
                                <i class="fi-rr-diploma text-primary me-3"></i>
                                <div>
                                    <strong>{{ get_phrase('Atmenesi szint') }}:</strong>
                                    <span class="ms-2">{{ $exam->pass_percentage }}%</span>
                                    @if($exam->pass_percentage_beginner && $exam->pass_percentage_beginner !== $exam->pass_percentage)
                                        <small class="text-muted ms-2">({{ get_phrase('kezdoknek') }}: {{ $exam->pass_percentage_beginner }}%)</small>
                                    @endif
                                </div>
                            </div>
                            <div class="instruction-item d-flex align-items-center">
                                <i class="fi-rr-refresh text-primary me-3"></i>
                                <div>
                                    <strong>{{ get_phrase('Maximalis probalkozas') }}:</strong>
                                    <span class="ms-2">
                                        @if($exam->type === 'practice')
                                            {{ get_phrase('Korlatan') }}
                                        @else
                                            {{ $exam->max_attempts }} ({{ get_phrase('felhasznalva') }}: {{ $attemptCount }})
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($exam->credit_points > 0)
                            <div class="instruction-item d-flex align-items-center">
                                <i class="fi-rr-star text-primary me-3"></i>
                                <div>
                                    <strong>{{ get_phrase('Kreditpont') }}:</strong>
                                    <span class="ms-2">{{ $exam->credit_points }} {{ get_phrase('pont') }}</span>
                                </div>
                            </div>
                            @endif

                            @if($exam->starts_at || $exam->ends_at)
                                <hr class="my-4">
                                <h5 class="mb-3">{{ get_phrase('Idopont') }}</h5>
                                @if($exam->starts_at)
                                    <div class="instruction-item d-flex align-items-center">
                                        <i class="fi-rr-calendar text-success me-3"></i>
                                        <div>
                                            <strong>{{ get_phrase('Kezdet') }}:</strong>
                                            <span class="ms-2">{{ $exam->starts_at->format('Y. m. d. H:i') }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if($exam->ends_at)
                                    <div class="instruction-item d-flex align-items-center">
                                        <i class="fi-rr-calendar-exclamation text-danger me-3"></i>
                                        <div>
                                            <strong>{{ get_phrase('Vege') }}:</strong>
                                            <span class="ms-2">{{ $exam->ends_at->format('Y. m. d. H:i') }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">
                                <i class="fi-rr-info text-info me-2"></i>
                                {{ get_phrase('Fontos tudnivalok') }}
                            </h5>
                            <ul class="mb-0">
                                <li class="mb-2">{{ get_phrase('A vizsga inditasa utan az ido automatikusan elindul.') }}</li>
                                <li class="mb-2">{{ get_phrase('Az idokorlat lejartakor a vizsga automatikusan beadasra kerul.') }}</li>
                                <li class="mb-2">{{ get_phrase('A valaszaid folyamatosan mentesre kerulnek, igy oldalt is frissitheted.') }}</li>
                                <li class="mb-2">{{ get_phrase('A kerdesek kozott szabadon navigalhatsz es barmelyikre visszaterhetesz.') }}</li>
                                <li class="mb-2">{{ get_phrase('A beadas elott atnezheted a megvalaszolt es megvalaszolatlan kerdeseket.') }}</li>
                                @if($exam->randomize_questions)
                                    <li class="mb-2">{{ get_phrase('A kerdesek veletlenszeru sorrendben jelennek meg.') }}</li>
                                @endif
                                @if($exam->randomize_answers)
                                    <li class="mb-2">{{ get_phrase('A valaszlehetosegek veletlenszeru sorrendben jelennek meg.') }}</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Start Panel -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                        <div class="card-body text-center">
                            @if(!$canStart)
                                <!-- Cannot Start -->
                                <div class="alert alert-danger mb-4">
                                    <i class="fi-rr-exclamation-triangle me-2"></i>
                                    {{ $reason }}
                                </div>

                                @if($currentAttempt)
                                    <!-- Has in-progress attempt -->
                                    <p class="text-muted mb-4">{{ get_phrase('Van egy folyamatban levo vizsgad. Folytasd vagy varaj az idokorlat lejartat.') }}</p>
                                    <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $currentAttempt->id]) }}" class="btn btn-warning btn-lg w-100">
                                        <i class="fi-rr-play me-1"></i>
                                        {{ get_phrase('Vizsga folytatasa') }}
                                    </a>
                                @else
                                    <a href="{{ route('student.exam.index') }}" class="btn btn-outline-primary btn-lg w-100">
                                        {{ get_phrase('Vissza a vizsgakhoz') }}
                                    </a>
                                @endif
                            @else
                                <!-- Can Start -->
                                <div class="mb-4">
                                    <i class="fi-rr-rocket-lunch display-4 text-primary mb-3"></i>
                                    <h4>{{ get_phrase('Kesz vagy?') }}</h4>
                                    <p class="text-muted">{{ get_phrase('A Start gombra kattintva elindul a vizsga es az ido.') }}</p>
                                </div>

                                <form action="{{ route('student.exam.start', $exam->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fi-rr-play me-1"></i>
                                        {{ get_phrase('Vizsga inditasa') }}
                                    </button>
                                </form>

                                <p class="text-muted small mt-3 mb-0">
                                    <i class="fi-rr-clock me-1"></i>
                                    {{ get_phrase('Idokorlat') }}: {{ $exam->duration_minutes }} {{ get_phrase('perc') }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ Exam Start Page Area End ------------>
@endsection
@push('js')@endpush
