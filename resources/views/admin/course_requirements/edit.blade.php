@extends('layouts.admin')
@push('title', get_phrase('Kurzus követelmény szerkesztése'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-clipboard-list me-2"></i>
                    <span>{{ get_phrase('Kurzus követelmény szerkesztése') }}</span>
                </h4>
                <a href="{{ route('admin.course-requirements.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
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
                    <form action="{{ route('admin.course-requirements.update', $requirement->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Course Selection -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="course_id">{{ get_phrase('Kurzus') }} <span class="text-danger">*</span></label>
                                <select name="course_id" id="course_id" class="form-control ol-form-control ol-select2" required>
                                    <option value="">{{ get_phrase('Válasszon kurzust...') }}</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id', $requirement->course_id) == $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                            @if ($course->credit_points > 0)
                                                ({{ $course->credit_points }} {{ get_phrase('kredit') }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- User Group Selection -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="user_group_id">{{ get_phrase('Felhasználói csoport') }}</label>
                                <select name="user_group_id" id="user_group_id" class="form-control ol-form-control ol-select2">
                                    <option value="">{{ get_phrase('Minden csoport') }}</option>
                                    @foreach ($user_groups as $group)
                                        <option value="{{ $group->id }}" {{ old('user_group_id', $requirement->user_group_id) == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">{{ get_phrase('Hagyja üresen, ha minden csoportra érvényes') }}</small>
                                @error('user_group_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Type Selection -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label ol-form-label">{{ get_phrase('Típus') }} <span class="text-danger">*</span></label>
                                <div class="d-flex gap-4 flex-wrap">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" id="type_mandatory" value="mandatory" {{ old('type', $requirement->type) === 'mandatory' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_mandatory">
                                            <span class="badge bg-danger">{{ get_phrase('Kötelező') }}</span>
                                            <small class="text-muted d-block">{{ get_phrase('A felhasználónak el kell végeznie') }}</small>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" id="type_optional" value="optional" {{ old('type', $requirement->type) === 'optional' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_optional">
                                            <span class="badge bg-info">{{ get_phrase('Opcionális') }}</span>
                                            <small class="text-muted d-block">{{ get_phrase('Szabadon választható') }}</small>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" id="type_recommended" value="recommended" {{ old('type', $requirement->type) === 'recommended' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="type_recommended">
                                            <span class="badge bg-warning">{{ get_phrase('Ajánlott') }}</span>
                                            <small class="text-muted d-block">{{ get_phrase('Nem kötelező, de ajánlott') }}</small>
                                        </label>
                                    </div>
                                </div>
                                @error('type')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date Range -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="starts_at">{{ get_phrase('Kezdő dátum') }}</label>
                                <input type="datetime-local" name="starts_at" id="starts_at" class="form-control ol-form-control"
                                    value="{{ old('starts_at', $requirement->starts_at ? $requirement->starts_at->format('Y-m-d\TH:i') : '') }}">
                                <small class="text-muted">{{ get_phrase('Hagyja üresen, ha azonnal érvényes') }}</small>
                                @error('starts_at')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="ends_at">{{ get_phrase('Befejező dátum') }}</label>
                                <input type="datetime-local" name="ends_at" id="ends_at" class="form-control ol-form-control"
                                    value="{{ old('ends_at', $requirement->ends_at ? $requirement->ends_at->format('Y-m-d\TH:i') : '') }}">
                                <small class="text-muted">{{ get_phrase('Hagyja üresen, ha nincs lejárat') }}</small>
                                @error('ends_at')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label ol-form-label" for="description">{{ get_phrase('Megjegyzés') }}</label>
                                <textarea name="description" id="description" rows="3" class="form-control ol-form-control" placeholder="{{ get_phrase('Admin megjegyzések a követelményről...') }}">{{ old('description', $requirement->description) }}</textarea>
                                @error('description')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.course-requirements.index') }}" class="btn ol-btn-light">{{ get_phrase('Mégse') }}</a>
                                    <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Mentés') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
<script>
    $(document).ready(function() {
        if ($('.ol-select2').length) {
            $('.ol-select2').select2({
                width: '100%'
            });
        }
    });
</script>
@endpush
