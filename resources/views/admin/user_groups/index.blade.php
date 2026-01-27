@extends('layouts.admin')
@push('title', get_phrase('User Groups'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-users me-2"></i>
                    <span>{{ get_phrase('Felhasználói csoportok') }}</span>
                    <span class="text-muted">({{ $user_groups->total() }})</span>
                </h4>
                <a href="javascript:void(0)" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px"
                   onclick="ajaxModal('{{ route('modal', ['admin.user_groups.create']) }}', '{{ get_phrase('Új csoport hozzáadása') }}')">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Új csoport hozzáadása') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- User Groups List -->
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
                                        <a class="dropdown-item" href="#" onclick="downloadPDF('.print-table', 'user-groups')"><i class="fi-rr-file-pdf"></i> {{ get_phrase('PDF') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="window.print();"><i class="fi-rr-print"></i> {{ get_phrase('Print') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6 mt-3 mt-md-0">
                            <form action="{{ route('admin.user-groups.index') }}" method="get" class="d-flex gap-3 justify-content-end">
                                <div class="search-input flex-grow-1">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                           placeholder="{{ get_phrase('Csoport keresése') }}"
                                           class="ol-form-control form-control" />
                                </div>
                                <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Keresés') }}</button>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    @if (count($user_groups) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($user_groups) . ' / ' . $user_groups->total() . ' ' . get_phrase('adat') }}
                            </p>
                        </div>
                        <div class="table-responsive" id="user_groups_list">
                            <table class="table eTable eTable-2 print-table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Név') }}</th>
                                        <th scope="col">{{ get_phrase('Slug') }}</th>
                                        <th scope="col">{{ get_phrase('Ingyenes') }}</th>
                                        <th scope="col">{{ get_phrase('Fizetős') }}</th>
                                        <th scope="col">{{ get_phrase('Állapot') }}</th>
                                        <th scope="col" class="print-d-none">{{ get_phrase('Műveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user_groups as $key => $group)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $user_groups->firstItem() + $key }}</p>
                                            </th>

                                            <td>
                                                <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                    <div class="dAdmin_profile_name">
                                                        <h4 class="title fs-14px">
                                                            {{ $group->name }}
                                                            @if($group->is_free)
                                                                <span class="badge bg-success text-white ms-2">{{ get_phrase('Ingyenes') }}</span>
                                                            @endif
                                                            @if($group->requires_payment)
                                                                <span class="badge bg-info text-white ms-2">{{ get_phrase('Fizetős') }}</span>
                                                            @endif
                                                        </h4>
                                                        @if($group->description)
                                                            <p class="text-muted text-12px">{{ Str::limit($group->description, 50) }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <code>{{ $group->slug }}</code>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name">
                                                    @if($group->is_free)
                                                        <i class="fi-rr-check text-success fs-20px"></i>
                                                    @else
                                                        <i class="fi-rr-cross-small text-muted fs-20px"></i>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name">
                                                    @if($group->requires_payment)
                                                        <i class="fi-rr-check text-info fs-20px"></i>
                                                    @else
                                                        <i class="fi-rr-cross-small text-muted fs-20px"></i>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-100px">
                                                    <span class="badge {{ $group->is_active ? 'bg-success' : 'bg-danger' }} text-white">
                                                        {{ get_phrase($group->is_active ? 'Aktív' : 'Inaktív') }}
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
                                                               onclick="ajaxModal('{{ route('modal', ['admin.user_groups.edit', 'id' => $group->id]) }}', '{{ get_phrase('Csoport szerkesztése') }}')">
                                                                {{ get_phrase('Szerkesztés') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                               onclick="confirmModal('{{ route('admin.user-group.delete', $group->id) }}')">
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
                    @if (count($user_groups) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($user_groups) . ' / ' . $user_groups->total() . ' ' . get_phrase('adat') }}
                            </p>
                            {{ $user_groups->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')@endpush
