@extends('layouts.admin')
@push('title', get_phrase('User Licenses'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-diploma me-2"></i>
                    <span>{{ get_phrase('Felhasználói licencek') }}</span>
                    <span class="text-muted">({{ $user_licenses->total() }})</span>
                </h4>
                <a href="{{ route('admin.user-license.create') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Licenc hozzárendelése') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    <form action="{{ route('admin.user-licenses.index') }}" method="get" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">{{ get_phrase('Felhasználó') }}</label>
                            <select name="user_id" class="form-control ol-form-control">
                                <option value="">{{ get_phrase('Összes felhasználó') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ get_phrase('Licenc típus') }}</label>
                            <select name="license_type_id" class="form-control ol-form-control">
                                <option value="">{{ get_phrase('Összes típus') }}</option>
                                @foreach($license_types as $type)
                                    <option value="{{ $type->id }}" {{ request('license_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ get_phrase('Állapot') }}</label>
                            <select name="status" class="form-control ol-form-control">
                                <option value="">{{ get_phrase('Összes állapot') }}</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                    {{ get_phrase('Aktív') }}
                                </option>
                                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>
                                    {{ get_phrase('Lejárt') }}
                                </option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>
                                    {{ get_phrase('Felfüggesztett') }}
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn ol-btn-primary me-2">
                                {{ get_phrase('Szűrés') }}
                            </button>
                            <a href="{{ route('admin.user-licenses.index') }}" class="btn ol-btn-light">
                                {{ get_phrase('Törlés') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- User Licenses List -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    <!-- Table -->
                    @if (count($user_licenses) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mb-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($user_licenses) . ' / ' . $user_licenses->total() . ' ' . get_phrase('adat') }}
                            </p>
                        </div>
                        <div class="table-responsive" id="user_licenses_list">
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Felhasználó') }}</th>
                                        <th scope="col">{{ get_phrase('Licenc') }}</th>
                                        <th scope="col">{{ get_phrase('Érvényes') }}</th>
                                        <th scope="col">{{ get_phrase('Pontok') }}</th>
                                        <th scope="col">{{ get_phrase('Állapot') }}</th>
                                        <th scope="col">{{ get_phrase('Műveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user_licenses as $key => $license)
                                        @php
                                            $isExpired = $license->valid_until < \Carbon\Carbon::today();
                                            $progressPercentage = $license->licenseType->credit_points_required > 0
                                                ? min(100, ($license->earned_credit_points / $license->licenseType->credit_points_required) * 100)
                                                : 100;
                                        @endphp
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $user_licenses->firstItem() + $key }}</p>
                                            </th>

                                            <td>
                                                <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                    <div class="dAdmin_profile_name">
                                                        <h4 class="title fs-14px">{{ $license->user->name }}</h4>
                                                        <p class="text-muted text-12px">{{ $license->user->email }}</p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p class="fw-bold">{{ $license->licenseType->name }}</p>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p class="text-12px">
                                                        {{ \Carbon\Carbon::parse($license->valid_from)->format('Y.m.d') }}
                                                        <br>
                                                        {{ \Carbon\Carbon::parse($license->valid_until)->format('Y.m.d') }}
                                                    </p>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="min-w-150px">
                                                    <p class="text-12px mb-1">
                                                        <strong>{{ $license->earned_credit_points }}</strong> / {{ $license->licenseType->credit_points_required }} {{ get_phrase('pont') }}
                                                    </p>
                                                    <div class="progress" style="height: 8px;">
                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                             style="width: {{ $progressPercentage }}%"
                                                             aria-valuenow="{{ $progressPercentage }}"
                                                             aria-valuemin="0"
                                                             aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-100px">
                                                    @if($license->status === 'suspended')
                                                        <span class="badge bg-warning text-dark">
                                                            {{ get_phrase('Felfüggesztett') }}
                                                        </span>
                                                    @elseif($isExpired)
                                                        <span class="badge bg-danger text-white">
                                                            {{ get_phrase('Lejárt') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success text-white">
                                                            {{ get_phrase('Aktív') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('admin.user-license.show', $license->id) }}">
                                                                {{ get_phrase('Részletek') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('admin.user-license.edit', $license->id) }}">
                                                                {{ get_phrase('Szerkesztés') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('admin.user-license.manual-credit', $license->id) }}">
                                                                {{ get_phrase('Kreditpont hozzáadása') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                               onclick="confirmModal('{{ route('admin.user-license.delete', $license->id) }}')">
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
                    @if (count($user_licenses) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenítve') . ' ' . count($user_licenses) . ' / ' . $user_licenses->total() . ' ' . get_phrase('adat') }}
                            </p>
                            {{ $user_licenses->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')@endpush
