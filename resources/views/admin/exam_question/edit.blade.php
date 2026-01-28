@extends('layouts.admin')
@push('title', get_phrase('Kerdes szerkesztese'))
@push('meta')@endpush
@push('css')
<style>
    .option-row {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
        align-items: center;
    }
    .option-row input[type="text"] {
        flex: 1;
    }
    .option-row .btn-remove {
        flex-shrink: 0;
    }
    .difficulty-option {
        display: inline-flex;
        align-items: center;
        padding: 8px 16px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin-right: 10px;
        margin-bottom: 10px;
        cursor: pointer;
    }
    .difficulty-option:hover {
        background-color: #f8f9fa;
    }
    .difficulty-option input {
        margin-right: 8px;
    }
    .difficulty-option.selected {
        background-color: #e7f1ff;
        border-color: #0d6efd;
    }
</style>
@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-pencil me-2"></i>
                    <span>{{ get_phrase('Kerdes szerkesztese') }} #{{ $question->id }}</span>
                </h4>
                <a href="{{ route('admin.exam_questions.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-arrow-left"></span>
                    <span>{{ get_phrase('Vissza') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    {{-- Info box if question is used in exams --}}
                    @if ($examUsageCount > 0)
                        <div class="alert alert-warning mb-4">
                            <i class="fi-rr-info me-2"></i>
                            {{ get_phrase('Ez a kerdes') }} <strong>{{ $examUsageCount }}</strong> {{ get_phrase('vizsgaban szerepel.') }}
                            {{ get_phrase('Modositas eseten az osszes erintett vizsga megvaltozik!') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.exam_question.update', $question->id) }}" method="POST" id="questionForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="exam_category_id">
                                        {{ get_phrase('Kategoria') }}
                                        <span class="text-danger ms-1">*</span>
                                    </label>
                                    <select class="form-control ol-form-control ol-select2 @error('exam_category_id') is-invalid @enderror"
                                            name="exam_category_id" id="exam_category_id" required>
                                        <option value="">{{ get_phrase('Valasszon kategoriat') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('exam_category_id', $question->exam_category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exam_category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label">
                                        {{ get_phrase('Tipus') }}
                                        <span class="text-danger ms-1">*</span>
                                    </label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="type" id="type_mcq"
                                                   value="mcq" {{ old('type', $question->type) === 'mcq' ? 'checked' : '' }} onchange="updateFormForType()">
                                            <label class="form-check-label" for="type_mcq">
                                                {{ get_phrase('Feleletvalasztos') }}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="type" id="type_true_false"
                                                   value="true_false" {{ old('type', $question->type) === 'true_false' ? 'checked' : '' }} onchange="updateFormForType()">
                                            <label class="form-check-label" for="type_true_false">
                                                {{ get_phrase('Igaz/Hamis') }}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="type" id="type_fill_blanks"
                                                   value="fill_blanks" {{ old('type', $question->type) === 'fill_blanks' ? 'checked' : '' }} onchange="updateFormForType()">
                                            <label class="form-check-label" for="type_fill_blanks">
                                                {{ get_phrase('Kitoltos') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="title">
                                        {{ get_phrase('Kerdes szovege') }}
                                        <span class="text-danger ms-1">*</span>
                                    </label>
                                    <textarea class="form-control ol-form-control text_editor @error('title') is-invalid @enderror"
                                              name="title" id="title" rows="4" required>{{ old('title', $question->title) }}</textarea>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- MCQ Options Section -->
                        <div id="mcq_section" class="mb-3" style="{{ $question->type === 'mcq' ? '' : 'display: none;' }}">
                            <label class="form-label ol-form-label">
                                {{ get_phrase('Valaszlehetosegek') }}
                                <span class="text-danger ms-1">*</span>
                            </label>
                            <div id="options_container">
                                @php
                                    $options = $question->options ?? [];
                                    $correctAnswers = $question->correct_answer ?? [];
                                @endphp
                                @forelse ($options as $index => $option)
                                    <div class="option-row">
                                        <input type="checkbox" name="correct_answer[]" value="{{ $index }}"
                                               class="form-check-input" {{ in_array($index, $correctAnswers) ? 'checked' : '' }}>
                                        <input type="text" name="options[]" class="form-control ol-form-control"
                                               placeholder="{{ get_phrase('Valasz') }} {{ $index + 1 }}" value="{{ $option }}">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove" onclick="removeOption(this)">
                                            <i class="fi-rr-trash"></i>
                                        </button>
                                    </div>
                                @empty
                                    <div class="option-row">
                                        <input type="checkbox" name="correct_answer[]" value="0" class="form-check-input">
                                        <input type="text" name="options[]" class="form-control ol-form-control"
                                               placeholder="{{ get_phrase('Valasz') }} 1">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove" onclick="removeOption(this)">
                                            <i class="fi-rr-trash"></i>
                                        </button>
                                    </div>
                                    <div class="option-row">
                                        <input type="checkbox" name="correct_answer[]" value="1" class="form-check-input">
                                        <input type="text" name="options[]" class="form-control ol-form-control"
                                               placeholder="{{ get_phrase('Valasz') }} 2">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove" onclick="removeOption(this)">
                                            <i class="fi-rr-trash"></i>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" class="btn btn-sm ol-btn-light mt-2" onclick="addOption()">
                                <i class="fi-rr-plus me-1"></i> {{ get_phrase('Valasz hozzaadasa') }}
                            </button>
                            <small class="d-block text-muted mt-1">{{ get_phrase('Jelold be a helyes valasz(oka)t') }}</small>
                        </div>

                        <!-- True/False Section -->
                        <div id="true_false_section" class="mb-3" style="{{ $question->type === 'true_false' ? '' : 'display: none;' }}">
                            <label class="form-label ol-form-label">
                                {{ get_phrase('Helyes valasz') }}
                                <span class="text-danger ms-1">*</span>
                            </label>
                            @php
                                $tfAnswer = $question->correct_answer[0] ?? null;
                            @endphp
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="correct_answer" id="answer_true"
                                           value="true" {{ $tfAnswer === 'true' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="answer_true">{{ get_phrase('Igaz') }}</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="correct_answer" id="answer_false"
                                           value="false" {{ $tfAnswer === 'false' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="answer_false">{{ get_phrase('Hamis') }}</label>
                                </div>
                            </div>
                        </div>

                        <!-- Fill in Blanks Section -->
                        <div id="fill_blanks_section" class="mb-3" style="{{ $question->type === 'fill_blanks' ? '' : 'display: none;' }}">
                            <label class="form-label ol-form-label" for="fill_answer">
                                {{ get_phrase('Helyes valasz') }}
                                <span class="text-danger ms-1">*</span>
                            </label>
                            @php
                                $fillAnswer = is_array($question->correct_answer) ? implode(', ', $question->correct_answer) : $question->correct_answer;
                            @endphp
                            <input type="text" class="form-control ol-form-control" name="correct_answer" id="fill_answer"
                                   placeholder="{{ get_phrase('Az elvart valasz szovege') }}" value="{{ $fillAnswer }}">
                            <small class="text-muted">{{ get_phrase('Tobb helyes valasz eseten vesszoval elvalasztva') }}</small>
                        </div>

                        <!-- Difficulty -->
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label">
                                        {{ get_phrase('Nehezseg') }}
                                        <span class="text-danger ms-1">*</span>
                                    </label>
                                    <div class="d-flex flex-wrap">
                                        @php
                                            $difficultyLabels = ['Nagyon konnyu', 'Konnyu', 'Kozepes', 'Nehez', 'Nagyon nehez'];
                                        @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="difficulty-option {{ old('difficulty', $question->difficulty) == $i ? 'selected' : '' }}">
                                                <input type="radio" name="difficulty" value="{{ $i }}"
                                                       {{ old('difficulty', $question->difficulty) == $i ? 'checked' : '' }}
                                                       onchange="updateDifficultySelection()">
                                                <span>{{ $i }} - {{ $difficultyLabels[$i-1] }}</span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="points">
                                        {{ get_phrase('Pontszam') }}
                                    </label>
                                    <input type="number" class="form-control ol-form-control @error('points') is-invalid @enderror"
                                           name="points" id="points" value="{{ old('points', $question->points) }}" min="1">
                                    @error('points')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="video_url">
                                        {{ get_phrase('Kerdes video URL') }}
                                    </label>
                                    <input type="url" class="form-control ol-form-control @error('video_url') is-invalid @enderror"
                                           name="video_url" id="video_url" value="{{ old('video_url', $question->video_url) }}"
                                           placeholder="https://...">
                                    <small class="text-muted">{{ get_phrase('VIZ-04: Video a kerdeshez') }}</small>
                                    @error('video_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="explanation_video_url">
                                        {{ get_phrase('Magyarazo video URL') }}
                                    </label>
                                    <input type="url" class="form-control ol-form-control @error('explanation_video_url') is-invalid @enderror"
                                           name="explanation_video_url" id="explanation_video_url"
                                           value="{{ old('explanation_video_url', $question->explanation_video_url) }}"
                                           placeholder="https://...">
                                    <small class="text-muted">{{ get_phrase('VIZ-15: Magyarazat video') }}</small>
                                    @error('explanation_video_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="explanation_text">
                                        {{ get_phrase('Magyarazat szoveg') }}
                                    </label>
                                    <textarea class="form-control ol-form-control @error('explanation_text') is-invalid @enderror"
                                              name="explanation_text" id="explanation_text" rows="3"
                                              placeholder="{{ get_phrase('Magyarazat a helyes valaszhoz') }}">{{ old('explanation_text', $question->explanation_text) }}</textarea>
                                    @error('explanation_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="is_public" id="is_public" value="1"
                                               {{ old('is_public', $question->is_public) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_public">
                                            {{ get_phrase('Publikus') }}
                                            <small class="text-muted">({{ get_phrase('VIZ-08: Lathatosag beallitasa') }})</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.exam_questions.index') }}" class="btn ol-btn-light">
                                    {{ get_phrase('Megse') }}
                                </a>
                                <button type="submit" class="btn ol-btn-primary">
                                    {{ get_phrase('Frissites') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
@include('admin.init')
<script>
    let optionCount = {{ count($question->options ?? []) ?: 2 }};

    function addOption() {
        const container = document.getElementById('options_container');
        const row = document.createElement('div');
        row.className = 'option-row';
        row.innerHTML = `
            <input type="checkbox" name="correct_answer[]" value="${optionCount}" class="form-check-input">
            <input type="text" name="options[]" class="form-control ol-form-control"
                   placeholder="{{ get_phrase('Valasz') }} ${optionCount + 1}">
            <button type="button" class="btn btn-sm btn-outline-danger btn-remove" onclick="removeOption(this)">
                <i class="fi-rr-trash"></i>
            </button>
        `;
        container.appendChild(row);
        optionCount++;
        updateOptionIndices();
    }

    function removeOption(button) {
        const container = document.getElementById('options_container');
        if (container.children.length > 2) {
            button.closest('.option-row').remove();
            updateOptionIndices();
        } else {
            toastr.warning('{{ get_phrase("Legalabb 2 valasz szukseges") }}');
        }
    }

    function updateOptionIndices() {
        const container = document.getElementById('options_container');
        const rows = container.querySelectorAll('.option-row');
        rows.forEach((row, index) => {
            const checkbox = row.querySelector('input[type="checkbox"]');
            checkbox.value = index;
        });
    }

    function updateFormForType() {
        const type = document.querySelector('input[name="type"]:checked').value;

        document.getElementById('mcq_section').style.display = type === 'mcq' ? 'block' : 'none';
        document.getElementById('true_false_section').style.display = type === 'true_false' ? 'block' : 'none';
        document.getElementById('fill_blanks_section').style.display = type === 'fill_blanks' ? 'block' : 'none';
    }

    function updateDifficultySelection() {
        document.querySelectorAll('.difficulty-option').forEach(option => {
            option.classList.remove('selected');
            if (option.querySelector('input').checked) {
                option.classList.add('selected');
            }
        });
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateFormForType();
        updateDifficultySelection();
    });
</script>
@endpush
