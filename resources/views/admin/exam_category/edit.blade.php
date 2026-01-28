@extends('layouts.admin')
@push('title', get_phrase('Kategoria szerkesztese'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-pencil me-2"></i>
                    <span>{{ get_phrase('Kategoria szerkesztese') }}: {{ $category->name }}</span>
                </h4>
                <a href="{{ route('admin.exam_category.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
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
                    {{-- Info box if category has questions --}}
                    @if ($category->questions->count() > 0)
                        <div class="alert alert-info mb-4">
                            <i class="fi-rr-info me-2"></i>
                            {{ get_phrase('Ez a kategoria') }} <strong>{{ $category->questions->count() }}</strong> {{ get_phrase('kerdessel rendelkezik.') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.exam_category.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="name">
                                        {{ get_phrase('Nev') }}
                                        <span class="text-danger ms-1">*</span>
                                    </label>
                                    <input type="text" class="form-control ol-form-control @error('name') is-invalid @enderror"
                                           name="name" id="name" value="{{ old('name', $category->name) }}"
                                           placeholder="{{ get_phrase('Kategoria neve') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="slug">
                                        {{ get_phrase('Slug') }}
                                        <small class="text-muted">({{ get_phrase('automatikus ha ures') }})</small>
                                    </label>
                                    <input type="text" class="form-control ol-form-control @error('slug') is-invalid @enderror"
                                           name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                                           placeholder="{{ get_phrase('URL-barat azonosito') }}">
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="description">
                                        {{ get_phrase('Leiras') }}
                                    </label>
                                    <textarea class="form-control ol-form-control @error('description') is-invalid @enderror"
                                              name="description" id="description" rows="3"
                                              placeholder="{{ get_phrase('Kategoria leirasa') }}">{{ old('description', $category->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="parent_id">
                                        {{ get_phrase('Szulo kategoria') }}
                                    </label>
                                    <select class="form-control ol-form-control ol-select2 @error('parent_id') is-invalid @enderror"
                                            name="parent_id" id="parent_id">
                                        <option value="">-- {{ get_phrase('Nincs') }} --</option>
                                        @foreach ($parentCategories as $parent)
                                            <option value="{{ $parent->id }}"
                                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">{{ get_phrase('A sajat kategoria nem valaszthato szulokent.') }}</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label ol-form-label" for="sort_order">
                                        {{ get_phrase('Sorrend') }}
                                    </label>
                                    <input type="number" class="form-control ol-form-control @error('sort_order') is-invalid @enderror"
                                           name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order) }}"
                                           min="0" placeholder="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            {{ get_phrase('Aktiv') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.exam_category.index') }}" class="btn ol-btn-light">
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
@endpush
