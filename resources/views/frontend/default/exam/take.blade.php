@extends('layouts.default')
@push('title', $exam->title . ' - ' . get_phrase('Vizsga'))
@push('meta')@endpush
@push('css')
<style>
/* Timer Bar */
.exam-timer-bar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1050;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 10px 0;
}
.exam-timer-bar .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.timer-countdown {
    font-size: 1.5rem;
    font-weight: bold;
    font-family: monospace;
}
.timer-countdown.warning {
    color: #ffc107;
}
.timer-countdown.danger {
    color: #dc3545;
    animation: pulse 1s infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Progress Indicator */
.progress-indicator {
    font-size: 1rem;
    color: #6c757d;
}

/* Main content offset for fixed header */
.exam-content {
    padding-top: 100px;
}

/* Question Card */
.question-card {
    border: none;
    border-radius: 12px;
}
.question-number {
    background: #0d6efd;
    color: #fff;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
.question-text {
    font-size: 1.15rem;
    line-height: 1.6;
}

/* Answer Options */
.answer-option {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 16px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.answer-option:hover {
    border-color: #0d6efd;
    background: #f8f9fa;
}
.answer-option.selected {
    border-color: #0d6efd;
    background: #e7f1ff;
}
.answer-option input[type="checkbox"],
.answer-option input[type="radio"] {
    margin-right: 12px;
}

/* Fill in blanks input */
.fill-blank-input {
    border: 2px solid #e9ecef;
    border-radius: 6px;
    padding: 8px 12px;
    width: 200px;
    margin: 0 5px;
}
.fill-blank-input:focus {
    border-color: #0d6efd;
    outline: none;
}

/* Navigation */
.nav-buttons {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

/* Progress Dots */
.progress-dots {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}
.progress-dot {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}
.progress-dot.unanswered {
    background: #e9ecef;
    color: #6c757d;
}
.progress-dot.answered {
    background: #198754;
    color: #fff;
}
.progress-dot.current {
    background: #0d6efd;
    color: #fff;
    transform: scale(1.15);
}
.progress-dot:hover {
    transform: scale(1.1);
}

/* Video Question */
.question-video {
    max-width: 100%;
    border-radius: 8px;
    margin-bottom: 20px;
}

/* Saving indicator */
.saving-indicator {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: rgba(0,0,0,0.8);
    color: #fff;
    padding: 10px 20px;
    border-radius: 8px;
    display: none;
}
.saving-indicator.show {
    display: block;
}
</style>
@endpush
@section('content')
    <!-- Timer Bar (VIZ-11) -->
    <div class="exam-timer-bar">
        <div class="container">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 me-3">{{ $exam->title }}</h5>
                <span class="badge bg-primary">{{ get_phrase('Vizsga') }}</span>
            </div>

            <!-- Progress (VIZ-12) -->
            <div class="progress-indicator">
                <span id="currentQuestion">{{ $currentIndex + 1 }}</span> / {{ $totalQuestions }} {{ get_phrase('kerdes') }}
            </div>

            <!-- Timer countdown (VIZ-11) -->
            <div class="d-flex align-items-center">
                <i class="fi-rr-clock me-2 fs-5"></i>
                <span id="countdown" class="timer-countdown" data-remaining="{{ $remainingTime }}">--:--</span>
            </div>

            <!-- Submit button -->
            <a href="{{ route('student.exam.confirm', ['id' => $exam->id, 'attempt' => $attempt->id]) }}" class="btn btn-success">
                <i class="fi-rr-check me-1"></i>
                {{ get_phrase('Befejezem') }}
            </a>
        </div>
    </div>

    <!------------ Exam Taking Area Start ------------>
    <section class="exam-content py-4">
        <div class="container">
            <div class="row">
                <!-- Question Area -->
                <div class="col-lg-8">
                    <div class="card question-card shadow-sm mb-4">
                        <div class="card-body p-4">
                            <!-- Question Header -->
                            <div class="d-flex align-items-center mb-4">
                                <div class="question-number me-3">{{ $currentIndex + 1 }}</div>
                                <div>
                                    <span class="badge bg-secondary">
                                        @if($question->type === 'mcq')
                                            {{ get_phrase('Feleletvalasztos') }}
                                        @elseif($question->type === 'true_false')
                                            {{ get_phrase('Igaz/Hamis') }}
                                        @elseif($question->type === 'fill_blanks')
                                            {{ get_phrase('Kitoltos') }}
                                        @endif
                                    </span>
                                    @if($question->points > 1)
                                        <span class="badge bg-info ms-1">{{ $question->points }} {{ get_phrase('pont') }}</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Question Video (if any) -->
                            @if($question->video_url)
                                <div class="mb-4">
                                    @if(str_contains($question->video_url, 'vimeo.com'))
                                        <iframe src="{{ $question->video_url }}" class="question-video" width="100%" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                                    @elseif(str_contains($question->video_url, 'youtube.com') || str_contains($question->video_url, 'youtu.be'))
                                        @php
                                            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $question->video_url, $matches);
                                            $videoId = $matches[1] ?? '';
                                        @endphp
                                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}" class="question-video" width="100%" height="360" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    @endif
                                </div>
                            @endif

                            <!-- Question Text -->
                            <div class="question-text mb-4">
                                {!! nl2br(e($question->title)) !!}
                            </div>

                            <!-- Answer Options -->
                            <div id="answerArea" data-question-id="{{ $question->id }}" data-question-type="{{ $question->type }}">
                                @if($question->type === 'mcq')
                                    <!-- Multiple Choice (can have multiple correct) -->
                                    @php
                                        $correctCount = is_array($question->correct_answer) ? count($question->correct_answer) : 1;
                                        $inputType = $correctCount > 1 ? 'checkbox' : 'radio';
                                    @endphp
                                    @if($correctCount > 1)
                                        <p class="text-muted small mb-3">
                                            <i class="fi-rr-info me-1"></i>
                                            {{ get_phrase('Tobb helyes valasz is lehetseges. Valassz') }} {{ $correctCount }} {{ get_phrase('lehetoseget!') }}
                                        </p>
                                    @endif
                                    @foreach($options as $index => $option)
                                        <label class="answer-option d-flex align-items-center {{ is_array($currentAnswer) ? (in_array($option, $currentAnswer) ? 'selected' : '') : ($currentAnswer === $option ? 'selected' : '') }}">
                                            <input type="{{ $inputType }}" name="answer" value="{{ $option }}"
                                                {{ is_array($currentAnswer) ? (in_array($option, $currentAnswer) ? 'checked' : '') : ($currentAnswer === $option ? 'checked' : '') }}>
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach

                                @elseif($question->type === 'true_false')
                                    <!-- True/False -->
                                    <label class="answer-option d-flex align-items-center {{ $currentAnswer === 'true' ? 'selected' : '' }}">
                                        <input type="radio" name="answer" value="true" {{ $currentAnswer === 'true' ? 'checked' : '' }}>
                                        <span>{{ get_phrase('Igaz') }}</span>
                                    </label>
                                    <label class="answer-option d-flex align-items-center {{ $currentAnswer === 'false' ? 'selected' : '' }}">
                                        <input type="radio" name="answer" value="false" {{ $currentAnswer === 'false' ? 'checked' : '' }}>
                                        <span>{{ get_phrase('Hamis') }}</span>
                                    </label>

                                @elseif($question->type === 'fill_blanks')
                                    <!-- Fill in the Blanks -->
                                    @php
                                        $blanks = is_array($question->correct_answer) ? count($question->correct_answer) : 1;
                                        $currentAnswers = is_array($currentAnswer) ? $currentAnswer : [$currentAnswer];
                                    @endphp
                                    <p class="text-muted small mb-3">
                                        <i class="fi-rr-info me-1"></i>
                                        {{ get_phrase('Toltsd ki a hianyzo reszeket!') }}
                                    </p>
                                    @for($i = 0; $i < $blanks; $i++)
                                        <div class="mb-3">
                                            <label class="form-label">{{ get_phrase('Valasz') }} {{ $i + 1 }}:</label>
                                            <input type="text" class="form-control fill-blank-input" name="answer[]"
                                                   value="{{ $currentAnswers[$i] ?? '' }}"
                                                   placeholder="{{ get_phrase('Ird ide a valaszt') }}...">
                                        </div>
                                    @endfor
                                @endif
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="nav-buttons mt-4">
                                @if($currentIndex > 0)
                                    <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id, 'q' => $currentIndex - 1]) }}" class="btn btn-outline-secondary">
                                        <i class="fi-rr-arrow-left me-1"></i>
                                        {{ get_phrase('Elozo') }}
                                    </a>
                                @else
                                    <span></span>
                                @endif

                                @if($currentIndex < $totalQuestions - 1)
                                    <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id, 'q' => $currentIndex + 1]) }}" class="btn btn-primary">
                                        {{ get_phrase('Kovetkezo') }}
                                        <i class="fi-rr-arrow-right ms-1"></i>
                                    </a>
                                @else
                                    <a href="{{ route('student.exam.confirm', ['id' => $exam->id, 'attempt' => $attempt->id]) }}" class="btn btn-success">
                                        <i class="fi-rr-check me-1"></i>
                                        {{ get_phrase('Befejezem') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Sidebar -->
                <div class="col-lg-4">
                    <div class="card shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-body">
                            <h6 class="mb-3">{{ get_phrase('Kerdesek') }}</h6>

                            <!-- Progress Dots -->
                            <div class="progress-dots">
                                @foreach($questionSummary as $qs)
                                    <a href="{{ route('student.exam.take', ['id' => $exam->id, 'attempt' => $attempt->id, 'q' => $qs['index']]) }}"
                                       class="progress-dot {{ $qs['index'] === $currentIndex ? 'current' : ($qs['answered'] ? 'answered' : 'unanswered') }}"
                                       title="{{ get_phrase('Kerdes') }} {{ $qs['index'] + 1 }}">
                                        {{ $qs['index'] + 1 }}
                                    </a>
                                @endforeach
                            </div>

                            <hr>

                            <!-- Legend -->
                            <div class="d-flex flex-wrap gap-3 small">
                                <div class="d-flex align-items-center">
                                    <span class="progress-dot current me-2" style="width: 16px; height: 16px; font-size: 0;"></span>
                                    {{ get_phrase('Jelenlegi') }}
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="progress-dot answered me-2" style="width: 16px; height: 16px; font-size: 0;"></span>
                                    {{ get_phrase('Megvalaszolva') }}
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="progress-dot unanswered me-2" style="width: 16px; height: 16px; font-size: 0;"></span>
                                    {{ get_phrase('Megvalaszolatlan') }}
                                </div>
                            </div>

                            <hr>

                            <!-- Summary -->
                            <div class="small text-muted">
                                <p class="mb-1">
                                    <strong>{{ count(array_filter($questionSummary, fn($q) => $q['answered'])) }}</strong> / {{ $totalQuestions }} {{ get_phrase('megvalaszolva') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ Exam Taking Area End ------------>

    <!-- Saving Indicator -->
    <div id="savingIndicator" class="saving-indicator">
        <i class="fi-rr-spinner me-2"></i>
        {{ get_phrase('Mentes') }}...
    </div>
@endsection
@push('js')
<script>
(function() {
    // Timer countdown (VIZ-11)
    const countdownEl = document.getElementById('countdown');
    let remainingSeconds = parseInt(countdownEl.dataset.remaining);

    function updateTimer() {
        if (remainingSeconds <= 0) {
            // Time's up - auto submit
            window.location.href = '{{ route("student.exam.confirm", ["id" => $exam->id, "attempt" => $attempt->id]) }}?auto=1';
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

        // Warning colors
        if (remainingSeconds <= 60) {
            countdownEl.classList.remove('warning');
            countdownEl.classList.add('danger');
        } else if (remainingSeconds <= 300) {
            countdownEl.classList.add('warning');
        }

        remainingSeconds--;
    }

    updateTimer();
    setInterval(updateTimer, 1000);

    // Auto-save answers
    const answerArea = document.getElementById('answerArea');
    const questionId = answerArea.dataset.questionId;
    const questionType = answerArea.dataset.questionType;
    const savingIndicator = document.getElementById('savingIndicator');
    let saveTimeout;

    function saveAnswer() {
        let answer;

        if (questionType === 'mcq') {
            const checked = answerArea.querySelectorAll('input:checked');
            if (checked.length === 0) {
                answer = null;
            } else if (checked.length === 1 && checked[0].type === 'radio') {
                answer = checked[0].value;
            } else {
                answer = Array.from(checked).map(el => el.value);
            }
        } else if (questionType === 'true_false') {
            const checked = answerArea.querySelector('input:checked');
            answer = checked ? checked.value : null;
        } else if (questionType === 'fill_blanks') {
            const inputs = answerArea.querySelectorAll('input[name="answer[]"]');
            answer = Array.from(inputs).map(el => el.value);
        }

        // Show saving indicator
        savingIndicator.classList.add('show');

        fetch('{{ route("student.exam.save", ["id" => $exam->id, "attempt" => $attempt->id]) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                question_id: questionId,
                answer: answer
            })
        })
        .then(response => response.json())
        .then(data => {
            setTimeout(() => {
                savingIndicator.classList.remove('show');
            }, 500);
        })
        .catch(error => {
            console.error('Save error:', error);
            savingIndicator.classList.remove('show');
        });
    }

    // Listen for changes
    answerArea.addEventListener('change', function(e) {
        // Update visual state
        if (e.target.type === 'radio' || e.target.type === 'checkbox') {
            const options = answerArea.querySelectorAll('.answer-option');
            options.forEach(opt => {
                const input = opt.querySelector('input');
                if (input.checked) {
                    opt.classList.add('selected');
                } else {
                    opt.classList.remove('selected');
                }
            });
        }

        // Debounced save
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(saveAnswer, 300);
    });

    answerArea.addEventListener('input', function(e) {
        if (e.target.classList.contains('fill-blank-input')) {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(saveAnswer, 500);
        }
    });

    // Prevent accidental page leave
    window.addEventListener('beforeunload', function(e) {
        e.preventDefault();
        e.returnValue = '{{ get_phrase("Biztosan el akarod hagyni a vizsgat?") }}';
    });
})();
</script>
@endpush
