@extends('layouts.default')
@push('title', $exam->title . ' - ' . get_phrase('Megoldasok'))
@push('meta')@endpush
@push('css')
<style>
.solutions-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
}
.solutions-header .stat {
    text-align: center;
    padding: 0 16px;
    border-right: 1px solid rgba(255,255,255,0.2);
}
.solutions-header .stat:last-child {
    border-right: none;
}
.solutions-header .stat-value {
    font-size: 1.5rem;
    font-weight: bold;
}
.solutions-header .stat-label {
    font-size: 0.875rem;
    opacity: 0.8;
}
.question-card {
    border: none;
    border-radius: 12px;
    margin-bottom: 16px;
    overflow: hidden;
}
.question-card.correct {
    border-left: 4px solid #198754;
}
.question-card.incorrect {
    border-left: 4px solid #dc3545;
}
.question-header {
    display: flex;
    align-items: center;
    padding: 16px 20px;
    background: #f8f9fa;
    cursor: pointer;
}
.question-header .question-number {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 12px;
    flex-shrink: 0;
}
.question-card.correct .question-number {
    background: #d1e7dd;
    color: #198754;
}
.question-card.incorrect .question-number {
    background: #f8d7da;
    color: #dc3545;
}
.question-header .question-preview {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.question-header .result-icon {
    margin-left: 12px;
    font-size: 1.25rem;
}
.question-header .result-icon.correct {
    color: #198754;
}
.question-header .result-icon.incorrect {
    color: #dc3545;
}
.question-body {
    padding: 20px;
}
.answer-option {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 8px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
}
.answer-option.user-selected {
    background: #fff3cd;
    border: 1px solid #ffc107;
}
.answer-option.correct-answer {
    background: #d1e7dd;
    border: 1px solid #198754;
}
.answer-option.user-selected.correct-answer {
    background: #d1e7dd;
    border: 2px solid #198754;
}
.answer-option.user-selected.wrong-answer {
    background: #f8d7da;
    border: 2px solid #dc3545;
}
.answer-option .option-marker {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    font-size: 0.875rem;
    background: #dee2e6;
    flex-shrink: 0;
}
.answer-option.correct-answer .option-marker {
    background: #198754;
    color: white;
}
.answer-option.user-selected.wrong-answer .option-marker {
    background: #dc3545;
    color: white;
}
.explanation-section {
    margin-top: 16px;
    padding: 16px;
    background: #e7f1ff;
    border-radius: 8px;
    border-left: 4px solid #0d6efd;
}
.explanation-section h6 {
    color: #0d6efd;
    margin-bottom: 8px;
}
.video-explanation {
    margin-top: 16px;
}
.video-explanation iframe {
    width: 100%;
    height: 315px;
    border-radius: 8px;
}
.comment-btn {
    margin-top: 12px;
}
.comment-form {
    margin-top: 16px;
    padding: 16px;
    background: #fff3cd;
    border-radius: 8px;
}
.comment-form textarea {
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 12px;
    resize: vertical;
}
.comment-submitted {
    color: #198754;
    font-size: 0.875rem;
}
</style>
@endpush
@section('content')
    <!------------ Exam Solutions Area Start ------------>
    <section class="course-content py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Solutions Header -->
                    <div class="solutions-header">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">{{ $exam->title }} - {{ get_phrase('Megoldasok') }}</h4>
                            <a href="{{ route('student.exam.result', ['id' => $exam->id, 'attempt' => $attempt->id]) }}" class="btn btn-light btn-sm">
                                <i class="fi-rr-arrow-left me-1"></i>
                                {{ get_phrase('Vissza az eredmenyhez') }}
                            </a>
                        </div>
                        <div class="d-flex justify-content-center">
                            <div class="stat">
                                <div class="stat-value">{{ number_format($attempt->score_percentage, 0) }}%</div>
                                <div class="stat-label">{{ get_phrase('Eredmeny') }}</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value text-success">{{ $attempt->correct_count }}</div>
                                <div class="stat-label">{{ get_phrase('Helyes') }}</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value text-danger">{{ $attempt->wrong_count }}</div>
                                <div class="stat-label">{{ get_phrase('Hibas') }}</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">{{ count($attempt->questions) }}</div>
                                <div class="stat-label">{{ get_phrase('Osszes') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Question List -->
                    <div class="accordion" id="questionsAccordion">
                        @foreach($questionsWithAnswers as $item)
                            @php
                                $question = $item['question'];
                                $isCorrect = $item['is_correct'];
                                $userAnswer = $item['user_answer'];
                                $correctAnswer = $item['correct_answer'];
                            @endphp
                            <div class="card question-card shadow-sm {{ $isCorrect ? 'correct' : 'incorrect' }}">
                                <div class="question-header" data-bs-toggle="collapse" data-bs-target="#question{{ $item['index'] }}">
                                    <div class="question-number">{{ $item['index'] }}</div>
                                    <div class="question-preview">{{ Str::limit(strip_tags($question->title), 80) }}</div>
                                    <div class="result-icon {{ $isCorrect ? 'correct' : 'incorrect' }}">
                                        @if($isCorrect)
                                            <i class="fi-rr-check"></i>
                                        @else
                                            <i class="fi-rr-cross"></i>
                                        @endif
                                    </div>
                                </div>

                                <div id="question{{ $item['index'] }}" class="collapse" data-bs-parent="#questionsAccordion">
                                    <div class="question-body">
                                        <!-- Question Text -->
                                        <div class="mb-4">
                                            <strong>{{ get_phrase('Kerdes') }}:</strong>
                                            <div class="mt-2">{!! $question->title !!}</div>
                                        </div>

                                        <!-- Question Video (if any) -->
                                        @if($question->video_url)
                                            <div class="mb-4">
                                                @php
                                                    $videoId = '';
                                                    if (preg_match('/vimeo\.com\/(\d+)/', $question->video_url, $matches)) {
                                                        $videoId = $matches[1];
                                                    }
                                                @endphp
                                                @if($videoId)
                                                    <div class="ratio ratio-16x9">
                                                        <iframe src="https://player.vimeo.com/video/{{ $videoId }}" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Answers -->
                                        @if($question->type === 'mcq')
                                            <div class="mb-4">
                                                <strong>{{ get_phrase('Valaszok') }}:</strong>
                                                <div class="mt-2">
                                                    @foreach($question->options as $optionIndex => $option)
                                                        @php
                                                            $optionLetter = chr(65 + $optionIndex); // A, B, C, D...
                                                            $isUserSelected = is_array($userAnswer)
                                                                ? in_array($option, $userAnswer)
                                                                : $userAnswer === $option;
                                                            $isCorrectOption = is_array($correctAnswer)
                                                                ? in_array($option, $correctAnswer)
                                                                : $correctAnswer === $option;
                                                            $optionClass = '';
                                                            if ($isCorrectOption) {
                                                                $optionClass .= ' correct-answer';
                                                            }
                                                            if ($isUserSelected) {
                                                                $optionClass .= ' user-selected';
                                                                if (!$isCorrectOption) {
                                                                    $optionClass .= ' wrong-answer';
                                                                }
                                                            }
                                                        @endphp
                                                        <div class="answer-option {{ $optionClass }}">
                                                            <div class="option-marker">
                                                                @if($isCorrectOption)
                                                                    <i class="fi-rr-check"></i>
                                                                @elseif($isUserSelected && !$isCorrectOption)
                                                                    <i class="fi-rr-cross"></i>
                                                                @else
                                                                    {{ $optionLetter }}
                                                                @endif
                                                            </div>
                                                            <span>{{ $option }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif($question->type === 'true_false')
                                            <div class="mb-4">
                                                <strong>{{ get_phrase('Valaszok') }}:</strong>
                                                <div class="mt-2">
                                                    @foreach(['true' => get_phrase('Igaz'), 'false' => get_phrase('Hamis')] as $val => $label)
                                                        @php
                                                            $isUserSelected = strtolower((string)$userAnswer) === $val;
                                                            $isCorrectOption = strtolower((string)($correctAnswer[0] ?? $correctAnswer)) === $val;
                                                            $optionClass = '';
                                                            if ($isCorrectOption) {
                                                                $optionClass .= ' correct-answer';
                                                            }
                                                            if ($isUserSelected) {
                                                                $optionClass .= ' user-selected';
                                                                if (!$isCorrectOption) {
                                                                    $optionClass .= ' wrong-answer';
                                                                }
                                                            }
                                                        @endphp
                                                        <div class="answer-option {{ $optionClass }}">
                                                            <div class="option-marker">
                                                                @if($isCorrectOption)
                                                                    <i class="fi-rr-check"></i>
                                                                @elseif($isUserSelected && !$isCorrectOption)
                                                                    <i class="fi-rr-cross"></i>
                                                                @else
                                                                    {{ $val === 'true' ? 'I' : 'H' }}
                                                                @endif
                                                            </div>
                                                            <span>{{ $label }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif($question->type === 'fill_blanks')
                                            <div class="mb-4">
                                                <strong>{{ get_phrase('Te valaszod') }}:</strong>
                                                <div class="mt-2 answer-option {{ $isCorrect ? 'correct-answer' : 'user-selected wrong-answer' }}">
                                                    {{ is_array($userAnswer) ? implode(', ', $userAnswer) : ($userAnswer ?: get_phrase('Nincs valasz')) }}
                                                </div>
                                                @if(!$isCorrect)
                                                    <strong class="mt-3 d-block">{{ get_phrase('Helyes valasz') }}:</strong>
                                                    <div class="mt-2 answer-option correct-answer">
                                                        {{ is_array($correctAnswer) ? implode(', ', $correctAnswer) : $correctAnswer }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Explanation Text (VIZ-15) -->
                                        @if($question->explanation_text)
                                            <div class="explanation-section">
                                                <h6><i class="fi-rr-lightbulb me-2"></i>{{ get_phrase('Magyarazat') }}</h6>
                                                <p class="mb-0">{!! $question->explanation_text !!}</p>
                                            </div>
                                        @endif

                                        <!-- Explanation Video (VIZ-15) -->
                                        @if($question->explanation_video_url)
                                            <div class="video-explanation">
                                                <h6><i class="fi-rr-play me-2"></i>{{ get_phrase('Magyarazo video') }}</h6>
                                                @php
                                                    $explVideoId = '';
                                                    if (preg_match('/vimeo\.com\/(\d+)/', $question->explanation_video_url, $matches)) {
                                                        $explVideoId = $matches[1];
                                                    }
                                                @endphp
                                                @if($explVideoId)
                                                    <div class="ratio ratio-16x9">
                                                        <iframe src="https://player.vimeo.com/video/{{ $explVideoId }}" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Comment Button (VIZ-16) -->
                                        <div class="comment-btn">
                                            @if($item['has_comment'])
                                                <span class="comment-submitted">
                                                    <i class="fi-rr-check me-1"></i>
                                                    {{ get_phrase('Mar kuldte megjegyzest') }}
                                                </span>
                                            @endif
                                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="toggleCommentForm({{ $question->id }})">
                                                <i class="fi-rr-comment me-1"></i>
                                                {{ get_phrase('Hiba jelzese') }}
                                            </button>
                                        </div>

                                        <!-- Comment Form (VIZ-16) -->
                                        <div id="commentForm{{ $question->id }}" class="comment-form" style="display: none;">
                                            <h6>{{ get_phrase('Hiba jelzese - Kerdes') }} {{ $item['index'] }}</h6>
                                            <textarea id="commentText{{ $question->id }}" rows="3" placeholder="{{ get_phrase('Ird le mi a problema ezzel a kerdessel...') }}"></textarea>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" class="btn btn-secondary btn-sm" onclick="toggleCommentForm({{ $question->id }})">
                                                    {{ get_phrase('Megse') }}
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm" onclick="submitComment({{ $question->id }})">
                                                    {{ get_phrase('Kuldes') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Bottom Navigation -->
                    <div class="d-flex justify-content-center mt-4">
                        <a href="{{ route('student.exam.result', ['id' => $exam->id, 'attempt' => $attempt->id]) }}" class="btn btn-primary">
                            <i class="fi-rr-arrow-left me-1"></i>
                            {{ get_phrase('Vissza az eredmenyhez') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ Exam Solutions Area End ------------>
@endsection
@push('js')
<script>
function toggleCommentForm(questionId) {
    const form = document.getElementById('commentForm' + questionId);
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function submitComment(questionId) {
    const commentText = document.getElementById('commentText' + questionId).value;

    if (!commentText.trim()) {
        alert('{{ get_phrase('Kerlek adj meg megjegyzest!') }}');
        return;
    }

    fetch('{{ route("student.exam.comment", ["id" => $exam->id, "attempt" => $attempt->id]) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            question_id: questionId,
            comment: commentText
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            toggleCommentForm(questionId);
            // Add submitted indicator
            const btn = document.querySelector(`[onclick="toggleCommentForm(${questionId})"]`).parentNode;
            if (!btn.querySelector('.comment-submitted')) {
                const indicator = document.createElement('span');
                indicator.className = 'comment-submitted me-2';
                indicator.innerHTML = '<i class="fi-rr-check me-1"></i>{{ get_phrase("Mar kuldte megjegyzest") }}';
                btn.insertBefore(indicator, btn.firstChild);
            }
        } else {
            alert(data.message || '{{ get_phrase("Hiba tortent") }}');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('{{ get_phrase("Hiba tortent") }}');
    });
}
</script>
@endpush
