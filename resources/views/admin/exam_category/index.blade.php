@extends('layouts.admin')
@push('title', get_phrase('Vizsga kategoriak'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-list me-2"></i>
                    <span>{{ get_phrase('Vizsga kategoriak') }}</span>
                </h4>
                <a href="{{ route('admin.exam_category.create') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Uj kategoria') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Categories list -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    @if ($categories->count() > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mb-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Osszesen') . ': ' . $categories->total() . ' ' . get_phrase('kategoria') }}
                            </p>
                        </div>
                        <div class="table-responsive course_list" id="course_list">
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Nev') }}</th>
                                        <th scope="col">{{ get_phrase('Szulo kategoria') }}</th>
                                        <th scope="col">{{ get_phrase('Kerdesek szama') }}</th>
                                        <th scope="col">{{ get_phrase('Statusz') }}</th>
                                        <th scope="col">{{ get_phrase('Muveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $counter = ($categories->currentPage() - 1) * $categories->perPage(); @endphp
                                    @foreach ($categories as $category)
                                        {{-- Parent category row --}}
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ ++$counter }}</p>
                                            </th>
                                            <td>
                                                <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                    <div class="dAdmin_profile_name">
                                                        <h4 class="title fs-14px fw-bold">{{ $category->name }}</h4>
                                                        <p class="sub-title2 text-12px text-muted">{{ $category->slug }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">--</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $category->questions->count() }}</span>
                                            </td>
                                            <td>
                                                @if ($category->is_active)
                                                    <span class="badge bg-success">{{ get_phrase('Aktiv') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ get_phrase('Inaktiv') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('admin.exam_category.edit', $category->id) }}">
                                                                {{ get_phrase('Szerkesztes') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam_category.toggle', $category->id) }}', 'POST')">
                                                                {{ $category->is_active ? get_phrase('Inaktivalas') : get_phrase('Aktivalas') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam_category.delete', $category->id) }}', 'DELETE')">
                                                                {{ get_phrase('Torles') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- Child categories --}}
                                        @foreach ($category->children as $child)
                                            <tr class="bg-light">
                                                <th scope="row">
                                                    <p class="row-number text-muted">--</p>
                                                </th>
                                                <td>
                                                    <div class="dAdmin_profile d-flex align-items-center min-w-200px ps-4">
                                                        <div class="dAdmin_profile_name">
                                                            <h4 class="title fs-14px">
                                                                <i class="fi-rr-arrow-small-right me-1"></i>
                                                                {{ $child->name }}
                                                            </h4>
                                                            <p class="sub-title2 text-12px text-muted ps-3">{{ $child->slug }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-primary">{{ $category->name }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $child->questions->count() }}</span>
                                                </td>
                                                <td>
                                                    @if ($child->is_active)
                                                        <span class="badge bg-success">{{ get_phrase('Aktiv') }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ get_phrase('Inaktiv') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                        <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <span class="fi-rr-menu-dots-vertical"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('admin.exam_category.edit', $child->id) }}">
                                                                    {{ get_phrase('Szerkesztes') }}
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam_category.toggle', $child->id) }}', 'POST')">
                                                                    {{ $child->is_active ? get_phrase('Inaktivalas') : get_phrase('Aktivalas') }}
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam_category.delete', $child->id) }}', 'DELETE')">
                                                                    {{ get_phrase('Torles') }}
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mt-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenit') . ': ' . $categories->count() . ' / ' . $categories->total() }}
                            </p>
                            {{ $categories->links() }}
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
<script>
    // Override confirmModal for methods other than GET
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
