<style>
    .quiz-title {
        font-size: 18px;
        font-weight: 500;
        margin-bottom: 12px;
        border-bottom: 1px solid #C3C9DA;
        padding-bottom: 20px;
        font-weight: 600;
    }

    .quiz-starter .starter-label {
        display: inline-block;
        width: 110px;
    }

    .quiz-starter p {
        font-size: 15px;
        font-weight: 500;
        color: #6e798a;
    }

    .question {
        min-height: 155px;
    }

    input[type="text"] {
        padding: 12px 50px 12px 20px;
        border-radius: 10px;
        border: 1px solid #6b738530;
        box-shadow: none !important;
    }

    .gradient-border {
        background: #fff;
        border: 2px solid #2f57ef;
        color: #212529;
        transition: .3s;
    }

    .gradient-border:hover {
        color: #fff;
        background: #2f57ef;
    }

    .serial {
        width: 30px;
        height: 30px;
        background: #F2F3F5;
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #quizTimer {
        width: 80px;
    }
</style>
@php
    $lesson = App\Models\Lesson::where('id', request()->route()->parameter('id'))
        ->firstOrNew();

    // Get the actual quiz from quizzes table using lesson_src
    $quizModel = App\Models\Quiz::find($lesson->lesson_src);

    // Use quiz model data if available, otherwise fall back to lesson data
    // For attempts/retake, use 3 as default if the value is empty, null, or 0
    $attempts = $quizModel->attempts ?? $lesson->retake ?? null;
    $attempts = ($attempts && $attempts > 0) ? $attempts : 3;

    $quiz = (object) [
        'id' => $quizModel->id ?? $lesson->id,
        'title' => $lesson->title,
        'description' => $lesson->description ?? ($quizModel->summary ?? ''),
        'duration' => $quizModel->duration ?? $lesson->duration,
        'total_mark' => $quizModel->total_mark ?? $lesson->total_mark ?? 0,
        'pass_mark' => $quizModel->pass_mark ?? $lesson->pass_mark ?? 0,
        'retake' => $attempts,
    ];

    // Get questions using the actual quiz ID from quizzes table
    $quiz_id = $quizModel->id ?? $lesson->lesson_src ?? $lesson->id;

    $questions = DB::table('questions')
        ->where('quiz_id', $quiz_id)
        ->get();

    $submits = DB::table('quiz_submissions')
        ->where('quiz_id', $quiz_id)
        ->where('user_id', auth()->user()->id)
        ->get();
@endphp

<div class="row px-4">
    <div class="col-12">
        <h4 class="quiz-title text-center mt-4"><span>{{ $quiz->title }}</span></h4>

        <div class="timer-container d-none">
            <div class="d-flex align-content-center gap-2 justify-content-end">
                <span>
                    <i class="fi fi-rr-clock-five"></i>
                </span>
                <span class="fw-600 fs-6">{{ get_phrase('Hátralévő idő') }}: </span>
                <p class="text-center fw-600 fs-6" id="quizTimer"></p>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <div class="description">
                @if(!empty($quiz->description))
                    {!! $quiz->description !!}
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>{{ get_phrase('Záróvizsga') }}</strong>
                        <p class="mb-0 mt-2">
                            {{ get_phrase('Ez a tanfolyam záróvizsgája. A vizsga sikeres teljesítéséhez el kell érned a megadott minimum pontszámot.') }}
                            {{ get_phrase('Olvasd el figyelmesen a kérdéseket és válaszolj a legjobb tudásod szerint.') }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


<div class="row px-4 quiz-starter">
    <div class="col-md-6">
        <p>
            @php
                $durationStr = $quiz->duration;
                $hours = 0;
                $minutes = 0;
                $seconds = 0;

                if (str_contains($durationStr, ':')) {
                    $durationParts = explode(':', $durationStr);
                    if (count($durationParts) === 3) {
                        $hours = (int)$durationParts[0];
                        $minutes = (int)$durationParts[1];
                        $seconds = (int)$durationParts[2];
                    } elseif (count($durationParts) === 2) {
                        $minutes = (int)$durationParts[0];
                        $seconds = (int)$durationParts[1];
                    }
                } else {
                    // Just minutes
                    $minutes = (int)$durationStr;
                }
            @endphp
            <span class="starter-label">{{ get_phrase('Időtartam') }}</span>
            <span>:
                @if($hours > 0) {{ $hours }} {{ get_phrase('óra') }} @endif
                {{ $minutes }} {{ get_phrase('perc') }}
                @if($seconds > 0) {{ $seconds }} {{ get_phrase('mp') }} @endif
            </span>
        </p>
        <p>
            <span class="starter-label">{{ get_phrase('Összes pont') }}</span>
            <span>: {{ $quiz->total_mark < 10 ? '0' : '' }}{{ $quiz->total_mark }}</span>
        </p>
        <p>
            <span class="starter-label">{{ get_phrase('Min. pontszám') }}</span>
            <span>: {{ $quiz->pass_mark < 10 ? '0' : '' }}{{ $quiz->pass_mark }}</span>
        </p>
        <p>
            <span class="starter-label">{{ get_phrase('Próbálkozások') }}</span>
            <span>: {{ $quiz->retake < 10 ? '0' : '' }}{{ $quiz->retake }}</span>
        </p>
    </div>
    <div class="col-md-6">
        <p>
            <span class="starter-label">{{ get_phrase('Kérdés típus') }}</span>
            <span class="text-capitalize">:
                @php
                    $types = $questions->pluck('type')->unique()->toArray();
                    $translatedTypes = array_map(function($type) {
                        $translations = [
                            'mcq' => 'Feleletválasztós',
                            'multiple_choice' => 'Többválasztós',
                            'true_false' => 'Igaz/Hamis',
                            'fill_in_the_blank' => 'Kitöltős',
                            'short_answer' => 'Rövid válasz',
                        ];
                        return $translations[$type] ?? str_replace('_', ' ', $type);
                    }, $types);
                @endphp
                {{ implode(', ', $translatedTypes) }}
            </span>
        </p>
        <p>
            <span class="starter-label">{{ get_phrase('Kitöltések') }}</span>
            <span>: {{ $submits->count() < 10 ? '0' : '' }}{{ $submits->count() }}</span>
        </p>
        <p>
            <span class="starter-label">{{ get_phrase('Kérdések száma') }}</span>
            <span>: {{ $questions->count() < 10 ? '0' : '' }}{{ $questions->count() }}</span>
        </p>
    </div>

    <div class="col-12 d-flex justify-content-center gap-3 mt-4">
        @foreach ($submits as $key => $submit)
            <button type="button" class="eBtn gradient-border result-btn" onclick="getResult(this)"
                id="{{ $submit->id }}">{{ get_phrase('Eredmény megtekintése') }} {{ ++$key }}</button>
        @endforeach

        @if ($submits->count() < $quiz->retake)
            <button type="button" class="eBtn gradient border-0"
                id="starterBtn">{{ get_phrase('Vizsga indítása') }}</button>
        @endif
    </div>
</div>

<div class="load-content px-4"></div>

<script src="{{ asset('assets/frontend/default/js/jquery-3.7.1.min.js') }}"></script>
<script>
    let starterContainer = document.querySelector('.quiz-starter');
    let starterBtn = document.querySelector('#starterBtn');
    let questionSection = document.querySelector('.question-section');
    let quizTimer = document.querySelector('#quizTimer');
    let description = document.querySelector('.description');
    let resultSection = document.querySelector('.result-section');
    let backBtn = document.querySelector('#backBtn');

    // start quiz
    if (starterBtn) {
        starterBtn.addEventListener('click', function() {
            starterContainer.classList.add('d-none');
            description.classList.add('d-none');
            $.ajax({
                type: "get",
                url: "{{ route('load.quiz.questions') }}",
                data: {
                    quiz_id: "{{ $quiz_id }}"
                },
                success: function(response) {
                    $('.load-content').html(response);
                    startTimer();
                }
            });
        });
    }

    function startTimer() {
        let timerContainer = document.querySelector('.timer-container');
        timerContainer.classList.remove('d-none');

        let duration = "{{ $quiz->duration }}";
        let hour = 0, minute = 0, second = 0;

        // Handle different duration formats
        if (duration.includes(":")) {
            // Format: "HH:MM:SS" or "MM:SS"
            let durationArr = duration.split(":");
            if (durationArr.length === 3) {
                hour = parseInt(durationArr[0]) || 0;
                minute = parseInt(durationArr[1]) || 0;
                second = parseInt(durationArr[2]) || 0;
            } else if (durationArr.length === 2) {
                minute = parseInt(durationArr[0]) || 0;
                second = parseInt(durationArr[1]) || 0;
            }
        } else {
            // Format: just minutes (e.g., "15")
            minute = parseInt(duration) || 15;
        }

        // update the initial timer
        quizTimer.innerHTML = (hour < 10 ? '0' + hour : hour) + ':' +
            (minute < 10 ? '0' + minute : minute) + ':' +
            (second < 10 ? '0' + second : second)

        // decrease the timer every second
        let timerInterval = setInterval(() => {
            if (hour === 0 && minute === 0 && second === 0) {
                clearInterval(timerInterval);
                endQuiz();
                return;
            }

            if (second === 0) {
                if (minute === 0) {
                    hour--;
                    minute = 59;
                } else {
                    minute--;
                }
                second = 59;
            } else {
                second--;
            }

            // update the timer
            quizTimer.innerHTML = (hour < 10 ? '0' + hour : hour) + ':' +
                (minute < 10 ? '0' + minute : minute) + ':' +
                (second < 10 ? '0' + second : second);
        }, 1000);
    }

    // load results
    function getResult(elem) {
        let id = $(elem).attr('id');
        description.classList.add('d-none');
        starterContainer.classList.add('d-none');

        $.ajax({
            type: "get",
            url: "{{ route('load.quiz.result') }}",
            data: {
                submit_id: id,
                quiz_id: "{{ $quiz_id }}"
            },
            success: function(response) {
                $('.load-content').html(response);
            }
        });
    }

    // end quiz
    function endQuiz() {
        submitQuiz();
    }

    // Auto-load result if quiz was just submitted
    @if(session('quiz_submitted') && session('quiz_submission_id'))
        $(document).ready(function() {
            description.classList.add('d-none');
            starterContainer.classList.add('d-none');

            $.ajax({
                type: "get",
                url: "{{ route('load.quiz.result') }}",
                data: {
                    submit_id: "{{ session('quiz_submission_id') }}",
                    quiz_id: "{{ $quiz_id }}"
                },
                success: function(response) {
                    $('.load-content').html(response);
                }
            });
        });
    @endif
</script>
