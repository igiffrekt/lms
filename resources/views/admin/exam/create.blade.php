@extends('layouts.admin')
@push('title', get_phrase('Uj vizsga'))
@push('meta')@endpush
@push('css')
<style>
    .form-section {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .form-section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #dee2e6;
    }
    .question-preview-box {
        background: #e8f4f8;
        border: 1px solid #bee5eb;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
    }
    .question-preview-count {
        font-size: 32px;
        font-weight: bold;
        color: #0c5460;
    }
</style>
@endpush

@section('content')
    <!-- Main section header and breadcrumb -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-graduation-cap me-2"></i>
                    <span>{{ get_phrase('Uj vizsga') }}</span>
                </h4>
                <a href="{{ route('admin.exam.index') }}" class="btn ol-btn-outline-secondary">
                    <span class="fi-rr-arrow-left me-1"></span>
                    {{ get_phrase('Vissza') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <form action="{{ route('admin.exam.store') }}" method="POST" id="examForm">
                        @csrf

                        <!-- Section 1: Alapadatok -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Alapadatok') }}</h5>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label ol-form-label" for="title">{{ get_phrase('Cim') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control ol-form-control @error('title') is-invalid @enderror"
                                        name="title" id="title" value="{{ old('title') }}"
                                        placeholder="{{ get_phrase('Vizsga cime') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="status">{{ get_phrase('Statusz') }} <span class="text-danger">*</span></label>
                                    <select class="form-control ol-form-control @error('status') is-invalid @enderror" name="status" id="status" required>
                                        <option value="inactive" {{ old('status', 'inactive') == 'inactive' ? 'selected' : '' }}>{{ get_phrase('Inaktiv') }}</option>
                                        <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>{{ get_phrase('Nyitott') }}</option>
                                        <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>{{ get_phrase('Lezart') }}</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label ol-form-label" for="description">{{ get_phrase('Leiras') }}</label>
                                    <textarea class="form-control ol-form-control @error('description') is-invalid @enderror"
                                        name="description" id="description" rows="3"
                                        placeholder="{{ get_phrase('Vizsga leirasa (nem kotelezo)') }}">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label ol-form-label">{{ get_phrase('Tipus') }} <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-4 flex-wrap">
                                        @foreach($types as $key => $label)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="type" id="type_{{ $key }}"
                                                    value="{{ $key }}" {{ old('type', 'regular') == $key ? 'checked' : '' }}>
                                                <label class="form-check-label" for="type_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('type')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Idozites (VIZ-01) -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Idozites') }}</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="starts_at">{{ get_phrase('Kezdes idopontja') }}</label>
                                    <input type="datetime-local" class="form-control ol-form-control @error('starts_at') is-invalid @enderror"
                                        name="starts_at" id="starts_at" value="{{ old('starts_at') }}">
                                    @error('starts_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="ends_at">{{ get_phrase('Befejezes idopontja') }}</label>
                                    <input type="datetime-local" class="form-control ol-form-control @error('ends_at') is-invalid @enderror"
                                        name="ends_at" id="ends_at" value="{{ old('ends_at') }}">
                                    @error('ends_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="duration_minutes">{{ get_phrase('Vizsga idotartam (perc)') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control ol-form-control @error('duration_minutes') is-invalid @enderror"
                                        name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', 60) }}"
                                        min="1" max="480" required>
                                    @error('duration_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="alert alert-info mb-0">
                                <small><i class="fi-rr-info me-1"></i> {{ get_phrase('Gyakorlo vizsga eseten nem kotelezo az idozites megadasa.') }}</small>
                            </div>
                        </div>

                        <!-- Section 3: Kérdésforrás -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Kérdésforrás') }}</h5>

                            <!-- Question source toggle -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="question_source" id="source_category" value="category" checked>
                                            <label class="form-check-label" for="source_category">
                                                <strong>{{ get_phrase('Vizsga kategóriákból') }}</strong>
                                                <small class="text-muted d-block">{{ get_phrase('Válassz kategóriákat a vizsga kérdésbankból') }}</small>
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="question_source" id="source_course" value="course">
                                            <label class="form-check-label" for="source_course">
                                                <strong>{{ get_phrase('Kurzus kvízből') }}</strong>
                                                <small class="text-muted d-block">{{ get_phrase('Használj kérdéseket egy kurzus kvízéből') }}</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Course/Quiz selection (hidden by default) -->
                            <div id="courseQuizSection" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label ol-form-label" for="course_id">{{ get_phrase('Kurzus') }}</label>
                                        <select class="form-control ol-form-control" name="course_id" id="course_id">
                                            <option value="">{{ get_phrase('Válassz kurzust...') }}</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                    {{ $course->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label ol-form-label" for="quiz_id">{{ get_phrase('Kvíz') }}</label>
                                        <select class="form-control ol-form-control" name="quiz_id" id="quiz_id" disabled>
                                            <option value="">{{ get_phrase('Előbb válassz kurzust...') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div id="quizQuestionsPreview" class="alert alert-info" style="display: none;">
                                            <strong>{{ get_phrase('Kérdések száma') }}:</strong> <span id="quizQuestionCount">-</span> |
                                            <strong>{{ get_phrase('Összpontszám') }}:</strong> <span id="quizTotalPoints">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Category-based selection -->
                            <div id="categorySection">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label ol-form-label" for="num_questions">{{ get_phrase('Kérdések száma') }} <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control ol-form-control @error('num_questions') is-invalid @enderror"
                                            name="num_questions" id="num_questions" value="{{ old('num_questions', 20) }}"
                                            min="1" max="200" required>
                                        @error('num_questions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label ol-form-label" for="difficulty_min">{{ get_phrase('Nehézség minimum') }}</label>
                                        <select class="form-control ol-form-control" name="difficulty_min" id="difficulty_min">
                                            <option value="">{{ get_phrase('Mind') }}</option>
                                            @for($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ old('difficulty_min') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label ol-form-label" for="difficulty_max">{{ get_phrase('Nehézség maximum') }}</label>
                                        <select class="form-control ol-form-control" name="difficulty_max" id="difficulty_max">
                                            <option value="">{{ get_phrase('Mind') }}</option>
                                            @for($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ old('difficulty_max') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label ol-form-label">{{ get_phrase('Kategoriak') }}</label>
                                    <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                        @forelse($categories as $category)
                                            <div class="form-check">
                                                <input class="form-check-input category-checkbox" type="checkbox"
                                                    name="question_category_ids[]" value="{{ $category->id }}"
                                                    id="cat_{{ $category->id }}"
                                                    {{ in_array($category->id, old('question_category_ids', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="cat_{{ $category->id }}">
                                                    {{ $category->name }}
                                                </label>
                                            </div>
                                        @empty
                                            <p class="text-muted mb-0">{{ get_phrase('Nincsenek kategoriak') }}</p>
                                        @endforelse
                                    </div>
                                    <small class="text-muted">{{ get_phrase('Ha nem jelolsz ki kategoriat, minden kategoriabol valasztunk.') }}</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label">{{ get_phrase('Elerheto kerdesek') }}</label>
                                    <div class="question-preview-box">
                                        <div class="question-preview-count" id="availableCount">-</div>
                                        <small class="text-muted">{{ get_phrase('db kerdes') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="randomize_questions" value="1"
                                            id="randomize_questions" {{ old('randomize_questions', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="randomize_questions">
                                            {{ get_phrase('Kerdesek keverese') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="randomize_answers" value="1"
                                            id="randomize_answers" {{ old('randomize_answers', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="randomize_answers">
                                            {{ get_phrase('Valaszok keverese') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Ertekeles (VIZ-19, VIZ-20) -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Ertekeles') }}</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="pass_percentage">{{ get_phrase('Atmenesi szazalek') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control ol-form-control @error('pass_percentage') is-invalid @enderror"
                                            name="pass_percentage" id="pass_percentage" value="{{ old('pass_percentage', 60) }}"
                                            min="0" max="100" required>
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('pass_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="pass_percentage_beginner">{{ get_phrase('Kezdo tanfolyamos atmenesi %') }}</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control ol-form-control @error('pass_percentage_beginner') is-invalid @enderror"
                                            name="pass_percentage_beginner" id="pass_percentage_beginner"
                                            value="{{ old('pass_percentage_beginner') }}"
                                            min="0" max="100">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('pass_percentage_beginner')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">{{ get_phrase('Ha ures, mindenkire az alap szazalek vonatkozik.') }}</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="max_attempts">{{ get_phrase('Max probalkozasok') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control ol-form-control @error('max_attempts') is-invalid @enderror"
                                        name="max_attempts" id="max_attempts" value="{{ old('max_attempts', 1) }}"
                                        min="1" max="10" required>
                                    @error('max_attempts')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 5: Megoldasok (VIZ-14) -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Megoldasok megjelenitese') }}</h5>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="d-flex gap-4 flex-wrap">
                                        @foreach($solutionOptions as $key => $label)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="show_solutions" id="sol_{{ $key }}"
                                                    value="{{ $key }}" {{ old('show_solutions', 'after_close') == $key ? 'checked' : '' }}>
                                                <label class="form-check-label" for="sol_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('show_solutions')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 6: Egyeb -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Egyeb beallitasok') }}</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="target_user_group_id">{{ get_phrase('Celcsoport') }}</label>
                                    <select class="form-control ol-form-control" name="target_user_group_id" id="target_user_group_id">
                                        <option value="">{{ get_phrase('Minden csoport') }}</option>
                                        @foreach($userGroups as $group)
                                            <option value="{{ $group->id }}" {{ old('target_user_group_id') == $group->id ? 'selected' : '' }}>
                                                {{ $group->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="target_tier_id">{{ get_phrase('Keret') }}</label>
                                    <select class="form-control ol-form-control" name="target_tier_id" id="target_tier_id">
                                        <option value="">{{ get_phrase('Minden keret') }}</option>
                                        @foreach($tiers as $tier)
                                            <option value="{{ $tier->id }}" {{ old('target_tier_id') == $tier->id ? 'selected' : '' }}>
                                                {{ $tier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label ol-form-label" for="credit_points">{{ get_phrase('Kreditpont') }}</label>
                                    <input type="number" class="form-control ol-form-control @error('credit_points') is-invalid @enderror"
                                        name="credit_points" id="credit_points" value="{{ old('credit_points', 0) }}"
                                        min="0" max="100">
                                    @error('credit_points')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_practice_required" value="1"
                                            id="is_practice_required" {{ old('is_practice_required') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_practice_required">
                                            {{ get_phrase('Havi gyakorlas kotelezo') }}
                                        </label>
                                        <small class="text-muted d-block">{{ get_phrase('A vizsgazoknak havonta legalabb egyszer gyakorolniuk kell.') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 7: Résztvevők -->
                        <div class="form-section">
                            <h5 class="form-section-title">{{ get_phrase('Résztvevők') }}</h5>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label ol-form-label">{{ get_phrase('Meghívott résztvevők') }}</label>
                                    <select class="form-control ol-form-control select2-multiple" name="participant_ids[]"
                                        id="participant_ids" multiple data-placeholder="{{ get_phrase('Válassz résztvevőket...') }}">
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ in_array($user->id, old('participant_ids', [])) ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">{{ get_phrase('Ha nem választasz résztvevőt, a vizsga a célcsoport minden tagjának elérhető lesz.') }}</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="notify_participants" value="1"
                                            id="notify_participants" {{ old('notify_participants', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notify_participants">
                                            {{ get_phrase('Email értesítés küldése a résztvevőknek') }}
                                        </label>
                                        <small class="text-muted d-block">{{ get_phrase('A kiválasztott résztvevők email értesítést kapnak a vizsgáról.') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('admin.exam.index') }}" class="btn ol-btn-outline-secondary">{{ get_phrase('Mégse') }}</a>
                            <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Vizsga létrehozása') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
    // Initialize Select2 for participant selector
    $(document).ready(function() {
        if ($.fn.select2) {
            $('#participant_ids').select2({
                placeholder: '{{ get_phrase("Válassz résztvevőket...") }}',
                allowClear: true,
                width: '100%'
            });
        }
    });

    // Toggle question source sections
    function toggleQuestionSource() {
        const isCategory = document.getElementById('source_category').checked;
        document.getElementById('categorySection').style.display = isCategory ? 'block' : 'none';
        document.getElementById('courseQuizSection').style.display = isCategory ? 'none' : 'block';

        // Clear course/quiz selection when switching to categories
        if (isCategory) {
            document.getElementById('course_id').value = '';
            document.getElementById('quiz_id').value = '';
            document.getElementById('quiz_id').disabled = true;
            document.getElementById('quizQuestionsPreview').style.display = 'none';
        }
    }

    document.getElementById('source_category').addEventListener('change', toggleQuestionSource);
    document.getElementById('source_course').addEventListener('change', toggleQuestionSource);

    // Load quizzes when course changes
    document.getElementById('course_id').addEventListener('change', function() {
        const courseId = this.value;
        const quizSelect = document.getElementById('quiz_id');

        if (!courseId) {
            quizSelect.innerHTML = '<option value="">{{ get_phrase("Előbb válassz kurzust...") }}</option>';
            quizSelect.disabled = true;
            document.getElementById('quizQuestionsPreview').style.display = 'none';
            return;
        }

        quizSelect.innerHTML = '<option value="">{{ get_phrase("Betöltés...") }}</option>';
        quizSelect.disabled = true;

        fetch(`{{ url('admin/exam/quizzes') }}/${courseId}`)
            .then(response => response.json())
            .then(data => {
                quizSelect.innerHTML = data.options;
                quizSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                quizSelect.innerHTML = '<option value="">{{ get_phrase("Hiba történt") }}</option>';
            });
    });

    // Load questions preview when quiz changes
    document.getElementById('quiz_id').addEventListener('change', function() {
        const quizId = this.value;
        const previewBox = document.getElementById('quizQuestionsPreview');

        if (!quizId) {
            previewBox.style.display = 'none';
            return;
        }

        fetch(`{{ url('admin/exam/questions-preview') }}/${quizId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('quizQuestionCount').textContent = data.count;
                document.getElementById('quizTotalPoints').textContent = data.total_points;
                previewBox.style.display = 'block';

                // Update num_questions max value
                document.getElementById('num_questions').max = data.count;
                if (parseInt(document.getElementById('num_questions').value) > data.count) {
                    document.getElementById('num_questions').value = data.count;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                previewBox.style.display = 'none';
            });
    });

    // Update available question count when filters change (category-based)
    function updateQuestionPreview() {
        // Only run for category-based selection
        if (document.getElementById('source_course').checked) return;

        const categoryIds = [];
        document.querySelectorAll('.category-checkbox:checked').forEach(cb => {
            categoryIds.push(cb.value);
        });

        const difficultyMin = document.getElementById('difficulty_min').value;
        const difficultyMax = document.getElementById('difficulty_max').value;

        fetch('{{ route("admin.exam.question_preview") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                category_ids: categoryIds.length > 0 ? categoryIds : null,
                difficulty_min: difficultyMin || null,
                difficulty_max: difficultyMax || null
            })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('availableCount').textContent = data.available_count;

            // Visual feedback if not enough questions
            const numQuestions = parseInt(document.getElementById('num_questions').value) || 0;
            const countEl = document.getElementById('availableCount');
            if (data.available_count < numQuestions) {
                countEl.classList.add('text-danger');
                countEl.classList.remove('text-success');
            } else {
                countEl.classList.add('text-success');
                countEl.classList.remove('text-danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('availableCount').textContent = '?';
        });
    }

    // Attach event listeners
    document.querySelectorAll('.category-checkbox').forEach(cb => {
        cb.addEventListener('change', updateQuestionPreview);
    });
    document.getElementById('difficulty_min').addEventListener('change', updateQuestionPreview);
    document.getElementById('difficulty_max').addEventListener('change', updateQuestionPreview);
    document.getElementById('num_questions').addEventListener('change', updateQuestionPreview);

    // Initial load
    document.addEventListener('DOMContentLoaded', updateQuestionPreview);
</script>
@endpush
