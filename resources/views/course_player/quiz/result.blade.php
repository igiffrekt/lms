<style>
    .question {
        min-height: auto !important;
    }
    .result-summary {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .result-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        border-radius: 50px;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .result-badge.success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    .result-badge.failed {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        color: white;
    }
    .score-display {
        font-size: 48px;
        font-weight: 700;
        color: #333;
    }
    .score-display small {
        font-size: 24px;
        color: #666;
    }
    .nav-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    .nav-buttons .btn {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #754ffe 0%, #9b7dff 100%);
        color: white;
        border: none;
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #6040d4 0%, #8a6cee 100%);
        color: white;
    }
    .btn-secondary-custom {
        background: white;
        color: #333;
        border: 2px solid #dee2e6;
    }
    .btn-secondary-custom:hover {
        background: #f8f9fa;
        color: #333;
    }
</style>

<div class="result">
    @php
        $submits = $result->submits ? json_decode($result->submits, true) : [];
        $correct_answers = $result->correct_answer ? json_decode($result->correct_answer, true) : [];
        $wrong_answers = $result->wrong_answer ? json_decode($result->wrong_answer, true) : [];
        $pass_mark = $quiz->pass_mark ?? 0;
        $question_count = $questions->count() > 0 ? $questions->count() : 1;

        // Calculate total marks from individual question points
        $total_mark = 0;
        $obtained_marks = 0;
        foreach ($questions as $q) {
            $questionPoints = $q->points ?? 1;
            $total_mark += $questionPoints;
            if (in_array($q->id, $correct_answers)) {
                $obtained_marks += $questionPoints;
            }
        }

        // Count answered vs unanswered questions
        $answered_question_ids = array_keys($submits);
        $unanswered_count = $question_count - count($answered_question_ids);
        $actual_wrong_count = count($wrong_answers) - $unanswered_count;
        if ($actual_wrong_count < 0) $actual_wrong_count = 0;
    @endphp

    {{-- Result Summary Card --}}
    <div class="result-summary text-center mx-4">
        @if ($obtained_marks >= $pass_mark)
            <div class="result-badge success">
                <i class="fas fa-check-circle"></i>
                {{ get_phrase('Gratulálunk! Sikeres vizsga!') }}
            </div>
        @else
            <div class="result-badge failed">
                <i class="fas fa-times-circle"></i>
                {{ get_phrase('Sajnos sikertelen vizsga') }}
            </div>
        @endif

        <div class="score-display mb-3">
            {{ number_format($obtained_marks, 0) }} <small>/ {{ $total_mark }} {{ get_phrase('pont') }}</small>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="row text-start">
                    <div class="col-6">
                        <p class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>{{ get_phrase('Helyes') }}:</strong> {{ count($correct_answers) }}</p>
                        <p class="mb-2"><i class="fas fa-times text-danger me-2"></i><strong>{{ get_phrase('Hibás') }}:</strong> {{ $actual_wrong_count }}</p>
                        @if ($unanswered_count > 0)
                            <p class="mb-2"><i class="fas fa-minus-circle text-warning me-2"></i><strong>{{ get_phrase('Kihagyott') }}:</strong> {{ $unanswered_count }}</p>
                        @endif
                    </div>
                    <div class="col-6">
                        <p class="mb-2"><i class="fas fa-list me-2"></i><strong>{{ get_phrase('Kérdések') }}:</strong> {{ $question_count }}</p>
                        <p class="mb-2"><i class="fas fa-star me-2"></i><strong>{{ get_phrase('Minimum') }}:</strong> {{ $pass_mark }} {{ get_phrase('pont') }}</p>
                        <p class="mb-2"><i class="fas fa-percentage me-2"></i><strong>{{ get_phrase('Százalék') }}:</strong> {{ $total_mark > 0 ? number_format(($obtained_marks / $total_mark) * 100, 0) : 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation Buttons --}}
        <div class="nav-buttons">
            <a href="{{ route('my.courses') }}" class="btn btn-primary-custom">
                <i class="fas fa-id-card"></i>
                {{ get_phrase('Licenszek oldala') }}
            </a>
            <a href="{{ route('courses') }}" class="btn btn-secondary-custom">
                <i class="fas fa-book"></i>
                {{ get_phrase('Tanfolyamok böngészése') }}
            </a>
        </div>
    </div>

    <hr class="mx-4">

    @foreach ($questions as $key => $question)
        @php
            // Handle answer - could be plain text or JSON
            $decoded_answer = json_decode($question->answer, true);
            if ($decoded_answer !== null && is_array($decoded_answer)) {
                $given_answer = implode(', ', $decoded_answer);
            } else {
                $given_answer = $question->answer ?? '';
            }

            $user_answers = array_key_exists($question->id, $submits) ? $submits[$question->id] : [];
            $is_unanswered = !array_key_exists($question->id, $submits);

            // Format user answer for display
            $user_answer_display = '';
            if (is_array($user_answers)) {
                $user_answer_display = implode(', ', $user_answers);
            } else {
                $user_answer_display = $user_answers;
            }
        @endphp

        <div class="result-question mb-4 px-4 @if ($key > 0)  @endif">
            <div class="mb-1 d-flex align-items-center gap-3">
                <span class="serial">{{ ++$key }}</span>
                <div>{!! $question->title !!}</div>
                <span class="badge bg-secondary" title="{{ get_phrase('Pontérték') }}">{{ $question->points ?? 1 }} {{ get_phrase('pont') }}</span>

                @if (in_array($question->id, $correct_answers))
                    <i class="fi fi-br-check text-success" title="{{ get_phrase('Helyes') }}"></i>
                @elseif($is_unanswered)
                    <i class="fi fi-br-minus-circle text-warning" title="{{ get_phrase('Megválaszolatlan') }}"></i>
                @elseif(in_array($question->id, $wrong_answers))
                    <i class="fi fi-br-cross-small text-danger" title="{{ get_phrase('Hibás') }}"></i>
                @endif
            </div>

            <div class="row gap-0">
                @if ($question->type == 'mcq')
                    @php $options = json_decode($question->options, true) ?? []; @endphp
                    @foreach ($options as $index => $option)
                        @php $val = $user_answers ? array_search($option, $user_answers) : ''; @endphp
                        <div class="col-sm-6">
                            <input class="form-check-input" type="checkbox" value="{{ $option }}" @if (is_numeric($val)) checked @endif disabled>
                            <label class="form-check-label text-capitalize">{{ $option }}</label>
                        </div>
                    @endforeach
                @elseif($question->type == 'fill_blanks')
                    <input type="text" class="form-control tagify" data-role="tagsinput" value="{{ json_encode($user_answers) }}" disabled>
                @elseif($question->type == 'true_false')
                    <div class="col-sm-2">
                        <input class="form-check-input" type="radio" disabled @if ($user_answers == 'true') checked @endif>
                        <label class="form-check-label">{{ get_phrase('Igaz') }}</label>
                    </div>
                    <div class="col-sm-2">
                        <input class="form-check-input" type="radio" disabled @if ($user_answers == 'false') checked @endif>
                        <label class="form-check-label">{{ get_phrase('Hamis') }}</label>
                    </div>
                @endif

                @if ($is_unanswered)
                    <p class="text-warning fw-600 mt-2">
                        <i class="fas fa-exclamation-triangle me-1"></i>{{ get_phrase('Nem válaszoltál erre a kérdésre') }}
                    </p>
                @elseif (!empty($user_answer_display))
                    <p class="text-muted mt-2">
                        <i class="fas fa-user me-1"></i><strong>{{ get_phrase('Te válaszod') }}:</strong> {{ $user_answer_display }}
                    </p>
                @endif

                <p class="text-success fw-600">
                    <i class="fas fa-check-circle me-1"></i>{{ get_phrase('Helyes válasz') }}: {{ $given_answer }}
                </p>
            </div>
        </div>
    @endforeach

    <div class="row mt-4 mb-4">
        <div class="col-12 d-flex gap-3 justify-content-center flex-wrap">
            <button type="button" class="eBtn gradient-border d-flex align-items-center gap-2" id="backBtn" onclick="back()">
                <i class="fas fa-arrow-left"></i>{{ get_phrase('Vissza a vizsgához') }}
            </button>
            <a href="{{ route('my.courses') }}" class="eBtn gradient border-0 d-flex align-items-center gap-2">
                <i class="fas fa-id-card"></i>{{ get_phrase('Licenszek oldala') }}
            </a>
            <a href="{{ route('courses') }}" class="eBtn gradient-border d-flex align-items-center gap-2">
                <i class="fas fa-book"></i>{{ get_phrase('Tanfolyamok böngészése') }}
            </a>
        </div>
    </div>
</div>

<script>
    // back to main
    function back() {
        description.classList.remove('d-none');
        starterContainer.classList.remove('d-none');
        document.querySelector('.result').remove();
    }

    $('.result .tagify:not(.inited)').each(function(index, element) {
        var tagify = new Tagify(element, {
            placeholder: '{{ get_phrase('Enter your keywords') }}'
        });
        $(element).addClass('inited');
    });
</script>
