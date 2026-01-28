@extends('layouts.admin')
@push('title', get_phrase('Vizsgak'))
@push('meta')@endpush
@push('css')@endpush

@section('content')
    <!-- Main section header and breadcrumb -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-graduation-cap me-2"></i>
                    <span>{{ get_phrase('Vizsgak') }}</span>
                </h4>
                <a href="{{ route('admin.exam.create') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Uj vizsga') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Start Admin area -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    <!-- Filters -->
                    <div class="row print-d-none mb-3 mt-3 row-gap-3">
                        <div class="col-md-9">
                            <form action="{{ route('admin.exam.index') }}" method="get" class="d-flex gap-3 flex-wrap">
                                <div class="min-w-150px">
                                    <select name="type" class="form-control ol-form-control" onchange="this.form.submit()">
                                        <option value="">{{ get_phrase('Minden tipus') }}</option>
                                        @foreach($types as $key => $label)
                                            <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="min-w-150px">
                                    <select name="status" class="form-control ol-form-control" onchange="this.form.submit()">
                                        <option value="">{{ get_phrase('Minden statusz') }}</option>
                                        @foreach($statuses as $key => $label)
                                            @if($key !== 'deleted')
                                                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="search-input flex-grow-1">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="{{ get_phrase('Kereses...') }}" class="ol-form-control form-control" />
                                </div>
                                <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Kereses') }}</button>
                            </form>
                        </div>
                        <div class="col-md-3 text-end">
                            <div class="custom-dropdown">
                                <button class="dropdown-header btn ol-btn-light">
                                    {{ get_phrase('Export') }}
                                    <i class="fi-rr-file-export ms-2"></i>
                                </button>
                                <ul class="dropdown-list">
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="downloadPDF('.print-table', 'exam-list')"><i class="fi-rr-file-pdf"></i> {{ get_phrase('PDF') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="window.print();"><i class="fi-rr-print"></i> {{ get_phrase('Print') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    @if (count($exams) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Showing') . ' ' . count($exams) . ' ' . get_phrase('of') . ' ' . $exams->total() . ' ' . get_phrase('data') }}
                            </p>
                        </div>
                        <div class="table-responsive course_list" id="course_list">
                            <table class="table eTable eTable-2 print-table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Cim') }}</th>
                                        <th scope="col">{{ get_phrase('Tipus') }}</th>
                                        <th scope="col">{{ get_phrase('Statusz') }}</th>
                                        <th scope="col">{{ get_phrase('Idozites') }}</th>
                                        <th scope="col">{{ get_phrase('Kerdesek') }}</th>
                                        <th scope="col">{{ get_phrase('Atmenesi %') }}</th>
                                        <th scope="col" class="print-d-none">{{ get_phrase('Muveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($exams as $key => $exam)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $exams->firstItem() + $key }}</p>
                                            </th>

                                            <td>
                                                <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                    <div class="dAdmin_profile_name">
                                                        <h4 class="title fs-14px">{{ $exam->title }}</h4>
                                                        @if($exam->targetUserGroup)
                                                            <small class="text-muted">{{ $exam->targetUserGroup->name }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name">
                                                    @php
                                                        $typeBadge = match($exam->type) {
                                                            'regular' => 'bg-primary',
                                                            'retake' => 'bg-warning text-dark',
                                                            'practice' => 'bg-success',
                                                            default => 'bg-secondary'
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $typeBadge }}">{{ $types[$exam->type] ?? $exam->type }}</span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name">
                                                    @if($exam->status === 'closed')
                                                        <span class="badge bg-danger">{{ $statuses[$exam->status] ?? $exam->status }}</span>
                                                    @else
                                                        <button type="button"
                                                            class="btn btn-sm status-toggle {{ $exam->status === 'open' ? 'btn-success' : 'btn-secondary' }}"
                                                            data-exam-id="{{ $exam->id }}"
                                                            data-url="{{ route('admin.exam.toggle', $exam->id) }}">
                                                            <span class="status-label">{{ $statuses[$exam->status] ?? $exam->status }}</span>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    @if($exam->starts_at || $exam->ends_at)
                                                        @if($exam->starts_at)
                                                            <small>{{ $exam->starts_at->format('Y.m.d H:i') }}</small>
                                                        @endif
                                                        @if($exam->starts_at && $exam->ends_at)
                                                            <br>-<br>
                                                        @endif
                                                        @if($exam->ends_at)
                                                            <small>{{ $exam->ends_at->format('Y.m.d H:i') }}</small>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">{{ get_phrase('Nincs idozitva') }}</span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name">
                                                    <p>{{ $exam->num_questions }} db</p>
                                                    <small class="text-muted">{{ $exam->duration_minutes }} perc</small>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name">
                                                    <p>{{ $exam->pass_percentage }}%</p>
                                                    @if($exam->pass_percentage_beginner)
                                                        <small class="text-muted">Kezdo: {{ $exam->pass_percentage_beginner }}%</small>
                                                    @endif
                                                </div>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('admin.exam_result.index', $exam->id) }}"><i class="fi-rr-chart-histogram me-2"></i>{{ get_phrase('Eredmenyek') }}</a></li>
                                                        <li><a class="dropdown-item" href="{{ route('admin.exam.edit', $exam->id) }}"><i class="fi-rr-edit me-2"></i>{{ get_phrase('Szerkesztes') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0);" onclick="confirmModal('{{ route('admin.exam.delete', $exam->id) }}')"><i class="fi-rr-trash me-2"></i>{{ get_phrase('Torles') }}</a></li>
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

                    <!-- Data info and Pagination -->
                    @if (count($exams) > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15">
                            <p class="admin-tInfo">
                                {{ get_phrase('Showing') . ' ' . count($exams) . ' ' . get_phrase('of') . ' ' . $exams->total() . ' ' . get_phrase('data') }}
                            </p>
                            {{ $exams->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End Admin area -->
@endsection
@push('js')
<script>
    $(document).ready(function() {
        // Status toggle button click handler
        $('.status-toggle').on('click', function() {
            var button = $(this);
            var url = button.data('url');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // Update button appearance
                        button.find('.status-label').text(response.label);

                        if (response.status === 'open') {
                            button.removeClass('btn-secondary').addClass('btn-success');
                        } else {
                            button.removeClass('btn-success').addClass('btn-secondary');
                        }
                    }
                },
                error: function() {
                    alert('{{ get_phrase("Hiba tortent a statusz valtoztatasa soran.") }}');
                }
            });
        });
    });
</script>
@endpush
