@extends('layouts.admin')
@push('title', get_phrase('License Types'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-id-badge me-2"></i>
                    <span>{{ get_phrase('Licenc típusok') }}</span>
                    <span class="text-muted">({{ $license_types->total() }})</span>
                </h4>
                <a href="javascript:void(0)" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px"
                   onclick="ajaxModal('{{ route('modal', ['admin.license_types.create']) }}', '{{ get_phrase('Új licenc típus hozzáadása') }}')">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Új licenc hozzáadása') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- License Types List -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    <div class="row print-d-none mb-3 mt-3 row-gap-3">
                        <div class="col-md-6 pt-2 pt-md-0">
                            <div class="custom-dropdown">
                                <button class="dropdown-header btn ol-btn-light">
                                    {{ get_phrase('Export') }}
                                    <i class="fi-rr-file-export ms-2"></i>
                                </button>
                                <ul class="dropdown-list">
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="downloadPDF('.print-table', 'license-types')"><i class="fi-rr-file-pdf"></i> {{ get_phrase('PDF') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="window.print();"><i class="fi-rr-print"></i> {{ get_phrase('Print') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6 mt-3 mt-md-0">
                            <form action="{{ route('admin.license-types.index') }}" method="get" class="d-flex gap-3 justify-content-end">
                                <div class="search-input flex-grow-1">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                           placeholder="{{ get_phrase('Licenc keresése') }}"
                                           class="ol-form-control form-control" />
                                </div>
                                <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Keresés') }}</button>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    @if (count($license_types) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($license_types) . ' / ' . $license_types->total() . ' ' . get_phrase('adat') }}
                            </p>
                        </div>
                        <div class="table-responsive" id="license_types_list">
                            <table class="table eTable eTable-2 print-table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Név') }}</th>
                                        <th scope="col">{{ get_phrase('Kreditpont') }}</th>
                                        <th scope="col">{{ get_phrase('Megújítás') }}</th>
                                        <th scope="col">{{ get_phrase('Állapot') }}</th>
                                        <th scope="col" class="print-d-none">{{ get_phrase('Műveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($license_types as $key => $type)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $license_types->firstItem() + $key }}</p>
                                            </th>

                                            <td>
                                                <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                    <div class="dAdmin_profile_name">
                                                        <h4 class="title fs-14px">{{ $type->name }}</h4>
                                                        @if($type->description)
                                                            <p class="text-muted text-12px">{{ Str::limit($type->description, 60) }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-100px">
                                                    <span class="badge bg-primary text-white">
                                                        {{ $type->credit_points_required }} {{ get_phrase('pont') }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-120px">
                                                    <p>
                                                        {{ $type->renewal_period_months }} {{ get_phrase('hónap') }}
                                                    </p>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-100px">
                                                    <span class="badge {{ $type->is_active ? 'bg-success' : 'bg-danger' }} text-white">
                                                        {{ get_phrase($type->is_active ? 'Aktív' : 'Inaktív') }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                               onclick="ajaxModal('{{ route('modal', ['admin.license_types.edit', 'id' => $type->id]) }}', '{{ get_phrase('Licenc típus szerkesztése') }}')">
                                                                {{ get_phrase('Szerkesztés') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                               onclick="confirmModal('{{ route('admin.license-type.delete', $type->id) }}')">
                                                                {{ get_phrase('Törlés') }}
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
                    @else
                        @include('admin.no_data')
                    @endif

                    <!-- Pagination -->
                    @if (count($license_types) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($license_types) . ' / ' . $license_types->total() . ' ' . get_phrase('adat') }}
                            </p>
                            {{ $license_types->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')@endpush
