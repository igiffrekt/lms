@extends('layouts.admin')
@push('title', get_phrase('Kurzus követelmények'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-clipboard-list me-2"></i>
                    <span>{{ get_phrase('Kurzus követelmények') }}</span>
                </h4>
                <a href="{{ route('admin.course-requirements.create') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Új követelmény') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter and list -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    <!-- Filters -->
                    <div class="row print-d-none mb-3 mt-3 row-gap-3">
                        <div class="col-md-12">
                            <form action="{{ route('admin.course-requirements.index') }}" method="get" class="d-flex gap-3 flex-wrap">
                                <div class="flex-grow-1" style="min-width: 150px;">
                                    <select name="user_group" class="form-control ol-form-control ol-select2">
                                        <option value="">{{ get_phrase('Minden csoport') }}</option>
                                        <option value="all" {{ request('user_group') === 'all' ? 'selected' : '' }}>{{ get_phrase('Minden felhasználó (null)') }}</option>
                                        @foreach ($user_groups as $group)
                                            <option value="{{ $group->id }}" {{ request('user_group') == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-grow-1" style="min-width: 150px;">
                                    <select name="type" class="form-control ol-form-control ol-select2">
                                        <option value="">{{ get_phrase('Minden típus') }}</option>
                                        <option value="mandatory" {{ request('type') === 'mandatory' ? 'selected' : '' }}>{{ get_phrase('Kötelező') }}</option>
                                        <option value="optional" {{ request('type') === 'optional' ? 'selected' : '' }}>{{ get_phrase('Opcionális') }}</option>
                                        <option value="recommended" {{ request('type') === 'recommended' ? 'selected' : '' }}>{{ get_phrase('Ajánlott') }}</option>
                                    </select>
                                </div>
                                <div class="flex-grow-1" style="min-width: 150px;">
                                    <select name="status" class="form-control ol-form-control ol-select2">
                                        <option value="">{{ get_phrase('Minden státusz') }}</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ get_phrase('Aktív') }}</option>
                                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>{{ get_phrase('Lejárt') }}</option>
                                        <option value="future" {{ request('status') === 'future' ? 'selected' : '' }}>{{ get_phrase('Jövőben') }}</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Szűrés') }}</button>
                                <a href="{{ route('admin.course-requirements.index') }}" class="btn ol-btn-light">{{ get_phrase('Törlés') }}</a>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    @if (count($requirements) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($requirements) . ' / ' . $requirements->total() . ' ' . get_phrase('adat') }}
                            </p>
                        </div>
                        <div class="table-responsive course_list" id="course_list">
                            <table class="table eTable eTable-2 print-table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Kurzus') }}</th>
                                        <th scope="col">{{ get_phrase('Felhasználói csoport') }}</th>
                                        <th scope="col">{{ get_phrase('Típus') }}</th>
                                        <th scope="col">{{ get_phrase('Érvényes') }}</th>
                                        <th scope="col">{{ get_phrase('Státusz') }}</th>
                                        <th scope="col" class="print-d-none">{{ get_phrase('Műveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($requirements as $key => $requirement)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $requirements->firstItem() + $key }}</p>
                                            </th>

                                            <td>
                                                <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                    <div class="dAdmin_profile_name">
                                                        <h4 class="title fs-14px">{{ $requirement->course->title ?? '-' }}</h4>
                                                        @if ($requirement->course->credit_points > 0)
                                                            <small class="text-muted">{{ $requirement->course->credit_points }} {{ get_phrase('kredit pont') }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p>
                                                        @if ($requirement->user_group_id)
                                                            {{ $requirement->userGroup->name ?? '-' }}
                                                        @else
                                                            <em>{{ get_phrase('Minden csoport') }}</em>
                                                        @endif
                                                    </p>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-100px">
                                                    @php
                                                        $typeBadgeClass = match($requirement->type) {
                                                            'mandatory' => 'bg-danger',
                                                            'optional' => 'bg-info',
                                                            'recommended' => 'bg-warning',
                                                            default => 'bg-secondary'
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $typeBadgeClass }} text-white">{{ $requirement->type_label }}</span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p>
                                                        @if ($requirement->starts_at || $requirement->ends_at)
                                                            {{ $requirement->starts_at ? $requirement->starts_at->format('Y-m-d') : '-' }}
                                                            -
                                                            {{ $requirement->ends_at ? $requirement->ends_at->format('Y-m-d') : '-' }}
                                                        @else
                                                            <em>{{ get_phrase('Korlátlan') }}</em>
                                                        @endif
                                                    </p>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-100px">
                                                    @php
                                                        $status = $requirement->status;
                                                        $statusBadge = match($status) {
                                                            'active' => ['class' => 'bg-success', 'label' => 'Aktív'],
                                                            'expired' => ['class' => 'bg-secondary', 'label' => 'Lejárt'],
                                                            'future' => ['class' => 'bg-primary', 'label' => 'Jövőben'],
                                                            default => ['class' => 'bg-secondary', 'label' => $status]
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $statusBadge['class'] }} text-white">{{ get_phrase($statusBadge['label']) }}</span>
                                                </div>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('admin.course-requirements.edit', $requirement->id) }}">{{ get_phrase('Szerkesztés') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.course-requirements.destroy', $requirement->id) }}')">{{ get_phrase('Törlés') }}</a></li>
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
                    @if (count($requirements) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($requirements) . ' / ' . $requirements->total() . ' ' . get_phrase('adat') }}
                            </p>
                            {{ $requirements->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')@endpush
