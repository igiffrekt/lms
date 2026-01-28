@extends('layouts.default')
@push('title', $exam->title . ' - ' . get_phrase('Beadas megerositese'))
@push('meta')@endpush
@push('css')
<style>
.confirm-card {
    border: none;
    border-radius: 12px;
}
.summary-item {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 8px;
}
.summary-item.answered {
    background: #d1e7dd;
    color: #0f5132;
}
.summary-item.unanswered {
    background: #f8d7da;
    color: #842029;
}
.question-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.question-badge {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
}
.question-badge.answered {
    background: #198754;
    color: #fff;
}
.question-badge.unanswered {
    background: #dc3545;
    color: #fff;
}
.timer-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
    color: #000;
    border-radius: 8px;
    padding: 15px;
}
</style>
@endpush
@section('content')
    <!------------ Exam Confirm Submit Area Start ------------>
    <section class="course-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Timer Warning -->
                    <div class="timer-warning mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fi-rr-clock fs-3 me-3"></i>
                                <div>
                                    <strong>{{ get_phrase('Hatralevo ido') }}:</strong>
                                    <span id="countdown" class="ms-2 fs-5 fw-bold" data-remaining="{{ $remainingTime }}">--:--</span>
                                </div>
                            </div>
                            <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id, 'q' => $currentIndex ?? 0]) }}" class="btn btn-dark btn-sm">
                                <i class="fi-rr-arrow-left me-1"></i>
                                {{ get_phrase('Vissza') }}
                            </a>
                        </div>
                    </div>

                    <!-- Confirmation Card (VIZ-17) -->
                    <div class="card confirm-card shadow-sm">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <i class="fi-rr-clipboard-check display-3 text-primary mb-3"></i>
                                <h3>{{ get_phrase('Vizsga beadasanak megerositese') }}</h3>
                                <p class="text-muted">{{ get_phrase('Ellenorizd a valaszaidat a beadas elott!') }}</p>
                            </div>

                            <!-- Summary Stats -->
                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="summary-item answered text-center">
                                        <div class="fs-3 fw-bold">{{ $answeredCount }}</div>
                                        <div>{{ get_phrase('Megvalaszolva') }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="summary-item unanswered text-center">
                                        <div class="fs-3 fw-bold">{{ $unanswered }}</div>
                                        <div>{{ get_phrase('Megvalaszolatlan') }}</div>
                                    </div>
                                </div>
                            </div>

                            @if($unanswered > 0)
                                <!-- Warning for unanswered -->
                                <div class="alert alert-warning d-flex align-items-center mb-4">
                                    <i class="fi-rr-exclamation-triangle fs-4 me-3"></i>
                                    <div>
                                        <strong>{{ get_phrase('Figyelem!') }}</strong>
                                        {{ $unanswered }} {{ get_phrase('kerdes meg megvalaszolatlan. A megvalaszolatlan kerdesekre 0 pontot kapsz.') }}
                                    </div>
                                </div>
                            @endif

                            <!-- Question Status List -->
                            <div class="mb-4">
                                <h5 class="mb-3">{{ get_phrase('Kerdesek allapota') }}</h5>
                                <div class="question-list">
                                    @foreach($questionSummary as $qs)
                                        <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id, 'q' => $qs['index']]) }}"
                                           class="question-badge {{ $qs['answered'] ? 'answered' : 'unanswered' }}"
                                           title="{{ $qs['answered'] ? get_phrase('Megvalaszolva') : get_phrase('Megvalaszolatlan') }}">
                                            {{ $qs['index'] + 1 }}
                                        </a>
                                    @endforeach
                                </div>
                                <div class="d-flex gap-4 mt-3 small">
                                    <div class="d-flex align-items-center">
                                        <span class="question-badge answered me-2" style="width: 16px; height: 16px; font-size: 0;"></span>
                                        {{ get_phrase('Megvalaszolva') }}
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="question-badge unanswered me-2" style="width: 16px; height: 16px; font-size: 0;"></span>
                                        {{ get_phrase('Megvalaszolatlan') }}
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Exam Info Reminder -->
                            <div class="mb-4">
                                <h5 class="mb-3">{{ get_phrase('Vizsga informacio') }}</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="fi-rr-diploma text-primary me-2"></i>
                                        {{ get_phrase('Atmenesi szint') }}: <strong>{{ $exam->pass_percentage }}%</strong>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fi-rr-interrogation text-primary me-2"></i>
                                        {{ get_phrase('Osszes kerdes') }}: <strong>{{ $totalQuestions }}</strong>
                                    </li>
                                </ul>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3">
                                <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id, 'q' => 0]) }}" class="btn btn-outline-secondary flex-grow-1">
                                    <i class="fi-rr-arrow-left me-1"></i>
                                    {{ get_phrase('Vissza a kerdesekhez') }}
                                </a>
                                <form action="{{ route('student.exam.submit', ['id' => $exam->id, 'attempt' => $attempt->id]) }}" method="POST" class="flex-grow-1" onsubmit="return confirmSubmit()">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fi-rr-check me-1"></i>
                                        {{ get_phrase('Vegleges beadas') }}
                                    </button>
                                </form>
                            </div>

                            <p class="text-muted small text-center mt-3 mb-0">
                                <i class="fi-rr-info me-1"></i>
                                {{ get_phrase('A beadas utan mar nem lehet modositani a valaszokat.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ Exam Confirm Submit Area End ------------>
@endsection
@push('js')
<script>
(function() {
    // Timer countdown
    const countdownEl = document.getElementById('countdown');
    let remainingSeconds = parseInt(countdownEl.dataset.remaining);

    function updateTimer() {
        if (remainingSeconds <= 0) {
            // Time's up - force submit
            document.querySelector('form').submit();
            return;
        }

        const hours = Math.floor(remainingSeconds / 3600);
        const minutes = Math.floor((remainingSeconds % 3600) / 60);
        const seconds = remainingSeconds % 60;

        let display = '';
        if (hours > 0) {
            display = String(hours).padStart(2, '0') + ':';
        }
        display += String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        countdownEl.textContent = display;
        remainingSeconds--;
    }

    updateTimer();
    setInterval(updateTimer, 1000);

    // Check if auto-redirected due to timeout
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('auto') === '1') {
        // Auto-submit after brief delay
        setTimeout(() => {
            document.querySelector('form').submit();
        }, 2000);
    }
})();

function confirmSubmit() {
    @if($unanswered > 0)
        return confirm('{{ get_phrase("Meg vannak megvalaszolatlan kerdesek. Biztosan be akarod adni a vizsgat?") }}');
    @else
        return true;
    @endif
}
</script>
@endpush
