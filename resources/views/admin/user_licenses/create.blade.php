@extends('layouts.admin')
@push('title', get_phrase('Assign License'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-diploma me-2"></i>
                    <span>{{ get_phrase('Licenc hozzárendelése') }}</span>
                </h4>
                <a href="{{ route('admin.user-licenses.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-arrow-left"></span>
                    <span>{{ get_phrase('Vissza a listához') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Create Form -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3 p-sm-4">
                    <form action="{{ route('admin.user-license.store') }}" method="post">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="user_id" class="form-label ol-form-label">
                                    {{ get_phrase('Felhasználó') }} <span class="text-danger">*</span>
                                </label>
                                <select name="user_id" id="user_id" class="form-control ol-form-control @error('user_id') is-invalid @enderror" required>
                                    <option value="">{{ get_phrase('Válassz felhasználót') }}</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="license_type_id" class="form-label ol-form-label">
                                    {{ get_phrase('Licenc típus') }} <span class="text-danger">*</span>
                                </label>
                                <select name="license_type_id" id="license_type_id" class="form-control ol-form-control @error('license_type_id') is-invalid @enderror" required>
                                    <option value="">{{ get_phrase('Válassz licenc típust') }}</option>
                                    @foreach($license_types as $type)
                                        <option value="{{ $type->id }}" {{ old('license_type_id') == $type->id ? 'selected' : '' }}
                                                data-credit="{{ $type->credit_points_required }}"
                                                data-months="{{ $type->renewal_period_months }}">
                                            {{ $type->name }} ({{ $type->credit_points_required }} pont / {{ $type->renewal_period_months }} hónap)
                                        </option>
                                    @endforeach
                                </select>
                                @error('license_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="valid_from" class="form-label ol-form-label">
                                    {{ get_phrase('Érvényes kezdete') }}
                                </label>
                                <input type="date"
                                       name="valid_from"
                                       id="valid_from"
                                       class="form-control ol-form-control @error('valid_from') is-invalid @enderror"
                                       value="{{ old('valid_from', date('Y-m-d')) }}">
                                <small class="text-muted">{{ get_phrase('Alapértelmezett: mai nap') }}</small>
                                @error('valid_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fi-rr-info me-2"></i>
                            {{ get_phrase('A licenc érvényessége automatikusan kiszámításra kerül a licenc típus megújítási periódusa alapján.') }}
                            {{ get_phrase('A kezdeti kreditpont 0 lesz.') }}
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.user-licenses.index') }}" class="btn ol-btn-light">
                                {{ get_phrase('Mégse') }}
                            </a>
                            <button type="submit" class="btn ol-btn-primary">
                                {{ get_phrase('Licenc hozzárendelése') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')@endpush
