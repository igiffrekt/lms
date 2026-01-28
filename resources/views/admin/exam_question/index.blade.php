@extends('layouts.admin')
@push('title', get_phrase('Kerdesbank'))
@push('meta')@endpush
@push('css')
<style>
    .difficulty-stars {
        color: #ffc107;
    }
    .difficulty-stars .empty {
        color: #e0e0e0;
    }
    .video-indicator {
        color: #6c757d;
    }
    .video-indicator.has-video {
        color: #0d6efd;
    }
</style>
@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-interrogation me-2"></i>
                    <span>{{ get_phrase('Kerdesbank') }}</span>
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.exam_question.import') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                        <span class="fi-rr-file-import"></span>
                        <span>{{ get_phrase('Import Excel') }}</span>
                    </a>
                    <a href="{{ route('admin.exam_question.create') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                        <span class="fi-rr-plus"></span>
                        <span>{{ get_phrase('Uj kerdes') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="ol-card mb-3">
        <div class="ol-card-body p-3">
            <form action="{{ route('admin.exam_questions.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Kategoria') }}</label>
                    <select name="category_id" class="form-control ol-form-control ol-select2">
                        <option value="">{{ get_phrase('Minden kategoria') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label ol-form-label">{{ get_phrase('Nehezseg') }}</label>
                    <select name="difficulty" class="form-control ol-form-control">
                        <option value="">{{ get_phrase('Mind') }}</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ request('difficulty') == $i ? 'selected' : '' }}>
                                {{ $i }} - {{ ['Nagyon konnyu', 'Konnyu', 'Kozepes', 'Nehez', 'Nagyon nehez'][$i-1] }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label ol-form-label">{{ get_phrase('Publikus') }}</label>
                    <select name="is_public" class="form-control ol-form-control">
                        <option value="">{{ get_phrase('Mind') }}</option>
                        <option value="yes" {{ request('is_public') === 'yes' ? 'selected' : '' }}>{{ get_phrase('Igen') }}</option>
                        <option value="no" {{ request('is_public') === 'no' ? 'selected' : '' }}>{{ get_phrase('Nem') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Kereses') }}</label>
                    <input type="text" name="search" class="form-control ol-form-control"
                           value="{{ request('search') }}" placeholder="{{ get_phrase('Kerdes szovege...') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn ol-btn-primary w-100">{{ get_phrase('Szures') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Questions list -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    @if ($questions->count() > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mb-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Osszesen') . ': ' . $questions->total() . ' ' . get_phrase('kerdes') }}
                            </p>
                        </div>
                        <div class="table-responsive">
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 50px;">ID</th>
                                        <th scope="col">{{ get_phrase('Kerdes') }}</th>
                                        <th scope="col" style="width: 100px;">{{ get_phrase('Tipus') }}</th>
                                        <th scope="col" style="width: 150px;">{{ get_phrase('Kategoria') }}</th>
                                        <th scope="col" style="width: 120px;">{{ get_phrase('Nehezseg') }}</th>
                                        <th scope="col" style="width: 80px;">{{ get_phrase('Publikus') }}</th>
                                        <th scope="col" style="width: 60px;">{{ get_phrase('Video') }}</th>
                                        <th scope="col" style="width: 100px;">{{ get_phrase('Muveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($questions as $question)
                                        <tr>
                                            <td>
                                                <span class="text-muted">#{{ $question->id }}</span>
                                            </td>
                                            <td>
                                                <div class="min-w-200px">
                                                    <p class="mb-0" title="{{ strip_tags($question->title) }}">
                                                        {{ Str::limit(strip_tags($question->title), 80) }}
                                                    </p>
                                                </div>
                                            </td>
                                            <td>
                                                @switch($question->type)
                                                    @case('mcq')
                                                        <span class="badge bg-primary">{{ get_phrase('Feleletvalasztos') }}</span>
                                                        @break
                                                    @case('true_false')
                                                        <span class="badge bg-info">{{ get_phrase('Igaz/Hamis') }}</span>
                                                        @break
                                                    @case('fill_blanks')
                                                        <span class="badge bg-warning text-dark">{{ get_phrase('Kitoltos') }}</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <span class="text-truncate d-block" style="max-width: 130px;" title="{{ $question->category->name ?? '-' }}">
                                                    {{ $question->category->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="difficulty-stars">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="fi-rr-star {{ $i <= $question->difficulty ? '' : 'empty' }}"></i>
                                                    @endfor
                                                </div>
                                            </td>
                                            <td>
                                                @if ($question->is_public)
                                                    <span class="badge bg-success">{{ get_phrase('Igen') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ get_phrase('Nem') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <i class="fi-rr-play-circle video-indicator {{ $question->has_video ? 'has-video' : '' }}"
                                                   title="{{ $question->has_video ? get_phrase('Van video') : get_phrase('Nincs video') }}"></i>
                                            </td>
                                            <td>
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('admin.exam_question.edit', $question->id) }}">
                                                                {{ get_phrase('Szerkesztes') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam_question.toggle', $question->id) }}', 'POST')">
                                                                {{ $question->is_public ? get_phrase('Privaatta teves') : get_phrase('Publikussa teves') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam_question.delete', $question->id) }}', 'DELETE')">
                                                                {{ get_phrase('Torles') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mt-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenit') . ': ' . $questions->count() . ' / ' . $questions->total() }}
                            </p>
                            {{ $questions->withQueryString()->links() }}
                        </div>
                    @else
                        @include('admin.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
@include('admin.init')
<script>
    function confirmModal(url, method = 'GET') {
        if (method === 'GET') {
            window.confirmModal(url);
        } else {
            Swal.fire({
                title: '{{ get_phrase("Biztosan folytatja?") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ get_phrase("Igen") }}',
                cancelButtonText: '{{ get_phrase("Megse") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;

                    let csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = '{{ csrf_token() }}';
                    form.appendChild(csrf);

                    if (method !== 'POST') {
                        let methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = method;
                        form.appendChild(methodInput);
                    }

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    }
</script>
@endpush
