@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ get_phrase('Uj kepzes letrehozasa') }}</h4>
                <a href="{{ route('admin.in.person.trainings') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> {{ get_phrase('Vissza') }}
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.in.person.training.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">{{ get_phrase('Cim') }} *</label>
                        <input type="text" name="title" class="form-control" required
                               value="{{ old('title') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ get_phrase('Leiras') }}</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ get_phrase('Kezdes') }} *</label>
                            <input type="datetime-local" name="starts_at" class="form-control" required
                                   value="{{ old('starts_at') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ get_phrase('Vege') }} *</label>
                            <input type="datetime-local" name="ends_at" class="form-control" required
                                   value="{{ old('ends_at') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ get_phrase('Helyszin') }}</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location') }}">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ get_phrase('Max resztvevok') }}</label>
                            <input type="number" name="max_participants" class="form-control" min="1"
                                   value="{{ old('max_participants') }}"
                                   placeholder="{{ get_phrase('Ures = korlатlan') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ get_phrase('Kreditpont') }}</label>
                            <input type="number" name="credit_points" class="form-control" min="0"
                                   value="{{ old('credit_points', 0) }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ get_phrase('Cel felhasznaloi csoport') }}</label>
                            <select name="target_user_group_id" class="form-select">
                                <option value="">{{ get_phrase('Minden csoport') }}</option>
                                @foreach($userGroups as $group)
                                    <option value="{{ $group->id }}" {{ old('target_user_group_id') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.in.person.trainings') }}" class="btn btn-secondary">
                            {{ get_phrase('Megse') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check"></i> {{ get_phrase('Letrehoz') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
