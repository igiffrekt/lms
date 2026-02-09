<style>
    .serial {
        width: 30px;
        height: 30px;
        background: #F2F3F5;
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .fill-text-note {
        color: #4b5675
    }
</style>

@php
    $lesson_history = App\Models\Watch_history::where('course_id', $course_details->id)
        ->where('student_id', auth()->user()->id)
        ->firstOrNew();
    $completed_lesson_arr = json_decode($lesson_history->completed_lesson, true);
    $completed_lesson_arr = is_array($completed_lesson_arr) ? $completed_lesson_arr : array();
@endphp

<form action="{{ route('quiz.submit', $quiz->quiz_model_id ?? $quiz->id) }}" method="post" class="quiz-submit-form">@csrf
    <input type="hidden" name="quiz_id" value="{{ $quiz->quiz_model_id ?? $quiz->id }}">
    @foreach ($questions as $key => $question)
        <div class="question px-4 mb-4 @if ($key > 0) d-none @endif">
            <div class="mb-3 d-flex gap-3">
                <span class="serial">{{ ++$key }} </span>
                @if($question->type == 'fill_blanks')
                    <div>
                        @php
                        $correct_answers = json_decode($question['answer'], true);
                        $question_title = remove_js(htmlspecialchars_decode_($question['title']));
                        foreach($correct_answers as $correct_answer):
                            $question_title = str_replace($correct_answer, ' _____ ', $question_title);
                        endforeach;
                        @endphp
                        {{ $question_title; }}
                    </div>
                @else
                    <div>{!! $question->title !!}</div>
                @endif
            </div>

            <div class="row gap-0">
                @if ($question->type == 'mcq')
                    @php $options = json_decode($question->options, true) ?? []; @endphp
                    @foreach ($options as $index => $option)
                        <div class="col-sm-6">
                            <input class="form-check-input" type="checkbox" name="{{ $question->id }}[]"
                                value="{{ $option }}" id="{{ $option }}-{{ $question->id }}">
                            <label class="form-check-label text-capitalize"
                                for="{{ $option }}-{{ $question->id }}">{{ $option }}</label>
                        </div>
                    @endforeach
                @elseif($question->type == 'fill_blanks')
                    <input type="text" class="form-control tagify" name="{{ $question->id }}" data-role="tagsinput">
                    <small class="fill-text-note">{{ get_phrase('Több választ is megadhatsz. Írd be a választ és nyomj Enter-t.') }}</small>
                @elseif($question->type == 'true_false')
                    <div class="col-sm-2">
                        <input class="form-check-input" type="radio" name="{{ $question->id }}" value="true"
                            id="question-{{ $question->id }}-true">
                        <label class="form-check-label"
                            for="question-{{ $question->id }}-true">{{ get_phrase('Igaz') }}</label>
                    </div>
                    <div class="col-sm-2">
                        <input class="form-check-input" type="radio" name="{{ $question->id }}" value="false"
                            id="question-{{ $question->id }}-false">
                        <label class="form-check-label"
                            for="question-{{ $question->id }}-false">{{ get_phrase('Hamis') }}</label>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</form>


@if ($questions->count() > 0)
    <div class="row">
        <div class="col-12 d-flex gap-3 justify-content-center">
            <button type="button" class="eBtn gradient border-0" id="prevBtn" onclick="prevQuestion()"><i
                    class="fi fi-rr-angle-small-left"></i>{{ get_phrase('Előző') }}</button>
            <button type="button" class="eBtn gradient border-0" id="nextBtn"
                onclick="nextQuestion()">{{ get_phrase('Következő') }}<i class="fi fi-rr-angle-small-right"></i></button>
            @php
                $retake_limit = $quiz->retake ?? 3;
            @endphp
            @if ($submits->count() < $retake_limit)
                <button type="button" class="eBtn gradient border-0 d-none" id="submitBtn"
                    onclick="submitQuiz()">{{ get_phrase('Beküldés') }}<i class="fi fi-rr-badge-check ms-2"></i></button>
            @endif
        </div>
    </div>
@endif

@include('course_player.init')

<script>
    let nextBtn = document.querySelector('#nextBtn');
    let prevBtn = document.querySelector('#prevBtn');
    let submitBtn = document.querySelector('#submitBtn');
    let submitForm = document.querySelector('.quiz-submit-form');
    let questions = document.querySelectorAll('.question');

    // Initialize buttons visibility
    if (questions.length === 1 && submitBtn) {
        nextBtn.classList.add('d-none'); // Hide Next button
        submitBtn.classList.remove('d-none'); // Show Submit button
    }

    // Next question
    function nextQuestion() {
        let selectQuestion = document.querySelector('.question:not(.d-none)');
        let nextQuestion = selectQuestion.nextElementSibling;
        if (nextQuestion && nextQuestion.classList.contains('question')) {
            selectQuestion.classList.add('d-none');
            nextQuestion.classList.remove('d-none');
        }
        let nextNextQuestion = nextQuestion ? nextQuestion.nextElementSibling : null;
        if (!(nextNextQuestion && nextNextQuestion.classList.contains('question'))) {
            // Show submit button if it exists
            if (submitBtn) {
                submitBtn.classList.remove('d-none');
            }
            if (nextBtn) {
                nextBtn.classList.add('d-none');
            }
        }
    }

    // Previous question
    function prevQuestion() {
        let selectQuestion = document.querySelector('.question:not(.d-none)');
        let prevQuestion = selectQuestion.previousElementSibling;
        if (prevQuestion && prevQuestion.classList.contains('question')) {
            selectQuestion.classList.add('d-none');
            prevQuestion.classList.remove('d-none');
        }
        if (nextBtn && nextBtn.classList.contains('d-none')) {
            nextBtn.classList.remove('d-none');
            if (submitBtn) {
                submitBtn.classList.add('d-none');
            }
        }
    }

    // Check if at least one question is answered
    function hasAnsweredQuestions() {
        var form = document.querySelector('.quiz-submit-form');
        var formData = new FormData(form);
        var answeredCount = 0;

        // Count answered questions (exclude _token and quiz_id)
        for (var pair of formData.entries()) {
            if (pair[0] !== '_token' && pair[0] !== 'quiz_id' && pair[1]) {
                answeredCount++;
                break; // At least one answer found
            }
        }

        return answeredCount > 0;
    }

    // Count unanswered questions
    function countUnansweredQuestions() {
        var totalQuestions = {{ $questions->count() }};
        var form = document.querySelector('.quiz-submit-form');
        var formData = new FormData(form);
        var answeredQuestionIds = new Set();

        for (var pair of formData.entries()) {
            if (pair[0] !== '_token' && pair[0] !== 'quiz_id' && pair[1]) {
                // Remove [] suffix for array inputs (mcq checkboxes)
                var questionId = pair[0].replace('[]', '');
                answeredQuestionIds.add(questionId);
            }
        }

        return totalQuestions - answeredQuestionIds.size;
    }

    // Submit quiz
    function submitQuiz() {
        // Validate: at least one question must be answered
        if (!hasAnsweredQuestions()) {
            alert('{{ get_phrase("Legalább egy kérdésre válaszolnod kell a vizsga beküldéséhez!") }}');
            return;
        }

        // Warn about unanswered questions
        var unanswered = countUnansweredQuestions();
        if (unanswered > 0) {
            var confirmMsg = '{{ get_phrase("Figyelem!") }} ' + unanswered + ' {{ get_phrase("kérdésre nem válaszoltál. A megválaszolatlan kérdések hibásnak számítanak. Biztosan beküldöd a vizsgát?") }}';
            if (!confirm(confirmMsg)) {
                return;
            }
        }

        // Use the Lesson ID for watch history (not Quiz model ID)
        var lessonId = "{{ $quiz->id }}";
        var completed_lesson_arr = @json($completed_lesson_arr);  // Convert the PHP array to a JavaScript array

        // Convert lessonId to string for proper comparison
        var lessonIdStr = String(lessonId);

        // Check if lessonId is in the completed_lesson_arr array
        var isCompleted = completed_lesson_arr.some(function(item) {
            return String(item) === lessonIdStr;
        });

        if (!isCompleted) {
            $.ajax({
                url: "{{ route('set.watch.history') }}", // Your route
                type: "post",
                data: {
                    lesson_id: lessonId,
                    course_id: "{{ $course_details->id }}"
                },
                success: function(response) {
                    submitForm.submit();
                },
                error: function(xhr, status, error) {
                    console.error("Error updating watch history:", xhr.responseText);
                    // Still submit even if watch history fails
                    submitForm.submit();
                }
            });
        } else {
            submitForm.submit();
        }
    }
</script>

