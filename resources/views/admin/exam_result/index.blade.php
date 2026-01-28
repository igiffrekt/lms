@extends('admin.init')

@section('content')
<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between flex-wrap align-items-center">
                <div class="d-flex align-items-center">
                    <h4>{{ $exam->title }} - Eredmenyek</h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.exam_result.export', ['examId' => $exam->id] + request()->query()) }}"
                       class="btn btn-success btn-sm">
                        <i class="fa fa-file-excel me-1"></i> Export Excel
                    </a>
                    <a href="{{ route('exam.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Vissza
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <h2 class="mb-1">{{ $stats['total'] }}</h2>
                <small class="text-muted">Osszes vizsgazo</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center bg-success bg-opacity-10">
            <div class="card-body py-3">
                <h2 class="mb-1 text-success">{{ $stats['passed'] }}</h2>
                <small class="text-muted">Sikeres</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center bg-danger bg-opacity-10">
            <div class="card-body py-3">
                <h2 class="mb-1 text-danger">{{ $stats['failed'] }}</h2>
                <small class="text-muted">Sikertelen</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <h2 class="mb-1">{{ $stats['total'] > 0 ? round(($stats['passed'] / $stats['total']) * 100) : 0 }}%</h2>
                <small class="text-muted">Sikeresseg</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <h2 class="mb-1">{{ round($stats['avg_score'] ?? 0) }}%</h2>
                <small class="text-muted">Atlag pontszam</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <h2 class="mb-1">{{ $stats['avg_time'] ? gmdate('i:s', $stats['avg_time']) : '-' }}</h2>
                <small class="text-muted">Atlag ido</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.exam_result.index', $exam->id) }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Statusz</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Mind</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Befejezett</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Folyamatban</option>
                    <option value="timed_out" {{ request('status') === 'timed_out' ? 'selected' : '' }}>Ido lejart</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Megfelelt</label>
                <select name="passed" class="form-select form-select-sm">
                    <option value="">Mind</option>
                    <option value="yes" {{ request('passed') === 'yes' ? 'selected' : '' }}>Igen</option>
                    <option value="no" {{ request('passed') === 'no' ? 'selected' : '' }}>Nem</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Datum-tol</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Datum-ig</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Kereses</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Nev vagy email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="fa fa-search me-1"></i> Szures
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Results Table -->
<div class="card">
    <div class="card-body">
        @if($attempts->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Felhasznalo</th>
                        <th>Csoport</th>
                        <th>Datum</th>
                        <th class="text-center">Ido</th>
                        <th class="text-center">Helyes/Osszes</th>
                        <th class="text-center">%</th>
                        <th class="text-center">Megfelelt</th>
                        <th class="text-center">Statusz</th>
                        <th class="text-end">Muveletek</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attempts as $attempt)
                    <tr>
                        <td>
                            <div>
                                <strong>{{ $attempt->user->name ?? 'N/A' }}</strong>
                                <br>
                                <small class="text-muted">{{ $attempt->user->email ?? '' }}</small>
                            </div>
                        </td>
                        <td>{{ $attempt->user->userGroup->name ?? '-' }}</td>
                        <td>
                            {{ $attempt->started_at?->format('Y-m-d H:i') }}
                            @if($attempt->completed_at)
                            <br>
                            <small class="text-muted">{{ $attempt->completed_at->format('H:i') }}</small>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($attempt->time_spent_seconds)
                                {{ gmdate('H:i:s', $attempt->time_spent_seconds) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            {{ $attempt->correct_count }}/{{ count($attempt->questions ?? []) }}
                        </td>
                        <td class="text-center">
                            <strong>{{ $attempt->score_percentage ?? 0 }}%</strong>
                        </td>
                        <td class="text-center">
                            @if($attempt->passed === true)
                                <span class="badge bg-success">Igen</span>
                            @elseif($attempt->passed === false)
                                <span class="badge bg-danger">Nem</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @switch($attempt->status)
                                @case('completed')
                                    <span class="badge bg-success">Befejezve</span>
                                    @break
                                @case('timed_out')
                                    <span class="badge bg-warning text-dark">Ido lejart</span>
                                    @break
                                @case('in_progress')
                                    <span class="badge bg-info">Folyamatban</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">{{ $attempt->status }}</span>
                            @endswitch
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.exam_result.detail', [$exam->id, $attempt->id]) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-eye"></i> Reszletek
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $attempts->appends(request()->query())->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fa fa-clipboard-list fa-3x text-muted mb-3"></i>
            <p class="text-muted">Nincs talalat a megadott szurokkel.</p>
        </div>
        @endif
    </div>
</div>
@endsection
