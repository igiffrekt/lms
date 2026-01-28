@extends('layouts.admin')
@push('title', get_phrase('Vizsga Riportok'))
@push('css')
<style>
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        color: white;
        text-align: center;
        margin-bottom: 20px;
    }
    .stat-card.success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stat-card.danger { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); }
    .stat-card.info { background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%); }
    .stat-card.warning { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); }
    .stat-card .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .stat-card .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    .chart-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 20px;
        margin-bottom: 20px;
    }
    .chart-card h5 {
        color: #495057;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }
    .filter-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 20px;
        margin-bottom: 20px;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .table-card .card-header {
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
    }
    .table-card .card-body {
        padding: 0;
    }
    .table-card table {
        margin-bottom: 0;
    }
    .progress-thin {
        height: 8px;
        border-radius: 4px;
    }
    .difficulty-bar {
        height: 20px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
    }
    .difficulty-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }
</style>
@endpush

@section('content')
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-chart-pie-alt me-2"></i>
                    <span>{{ get_phrase('Vizsga Riportok') }}</span>
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.exam_reports.export_pdf', request()->query()) }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                        <span class="fi-rr-file-pdf"></span>
                        <span>{{ get_phrase('PDF Export') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <form action="{{ route('admin.exam_reports') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">{{ get_phrase('Vizsga') }}</label>
                <select name="exam_id" class="form-select ol-form-control">
                    <option value="">{{ get_phrase('Minden vizsga') }}</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ $selectedExamId == $exam->id ? 'selected' : '' }}>
                            {{ $exam->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ get_phrase('Csoport') }}</label>
                <select name="user_group_id" class="form-select ol-form-control">
                    <option value="">{{ get_phrase('Minden csoport') }}</option>
                    @foreach($userGroups as $group)
                        <option value="{{ $group->id }}" {{ $selectedUserGroupId == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ get_phrase('Dátum-tól') }}</label>
                <input type="date" name="date_from" class="form-control ol-form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ get_phrase('Dátum-ig') }}</label>
                <input type="date" name="date_to" class="form-control ol-form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn ol-btn-primary w-100">
                    <i class="fi-rr-filter me-2"></i>{{ get_phrase('Szűrés') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-md-2">
            <div class="stat-card">
                <div class="stat-value">{{ number_format($totalAttempts) }}</div>
                <div class="stat-label">{{ get_phrase('Összes vizsgázás') }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card success">
                <div class="stat-value">{{ number_format($passedAttempts) }}</div>
                <div class="stat-label">{{ get_phrase('Sikeres') }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card danger">
                <div class="stat-value">{{ number_format($failedAttempts) }}</div>
                <div class="stat-label">{{ get_phrase('Sikertelen') }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card info">
                <div class="stat-value">{{ $totalAttempts > 0 ? round(($passedAttempts / $totalAttempts) * 100) : 0 }}%</div>
                <div class="stat-label">{{ get_phrase('Sikerességi ráta') }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card warning">
                <div class="stat-value">{{ $avgScore }}%</div>
                <div class="stat-label">{{ get_phrase('Átlag pontszám') }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card">
                <div class="stat-value">{{ $avgTime ? gmdate('i:s', $avgTime) : '-' }}</div>
                <div class="stat-label">{{ get_phrase('Átlag idő') }}</div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row">
        <div class="col-md-8">
            <div class="chart-card">
                <h5><i class="fi-rr-chart-line-up me-2"></i>{{ get_phrase('Napi vizsgázások trendje') }}</h5>
                <canvas id="dailyTrendChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="chart-card">
                <h5><i class="fi-rr-chart-pie me-2"></i>{{ get_phrase('Sikeres/Sikertelen arány') }}</h5>
                <canvas id="passRateChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row">
        <div class="col-md-6">
            <div class="chart-card">
                <h5><i class="fi-rr-chart-histogram me-2"></i>{{ get_phrase('Pontszám eloszlás') }}</h5>
                <canvas id="scoreDistributionChart" height="150"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-card">
                <h5><i class="fi-rr-users me-2"></i>{{ get_phrase('Teljesítmény csoportonként') }}</h5>
                <canvas id="groupPerformanceChart" height="150"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row">
        <!-- Top Performers -->
        <div class="col-md-6">
            <div class="table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fi-rr-trophy me-2"></i>{{ get_phrase('Top teljesítők') }}</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ get_phrase('Név') }}</th>
                                <th class="text-center">{{ get_phrase('Vizsgák') }}</th>
                                <th class="text-center">{{ get_phrase('Átlag') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPerformers as $index => $performer)
                            <tr>
                                <td>
                                    @if($index < 3)
                                        <span class="badge {{ $index == 0 ? 'bg-warning' : ($index == 1 ? 'bg-secondary' : 'bg-danger') }}">
                                            {{ $index + 1 }}
                                        </span>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $performer->user->name ?? 'N/A' }}</strong>
                                    <br><small class="text-muted">{{ $performer->user->email ?? '' }}</small>
                                </td>
                                <td class="text-center">
                                    {{ $performer->exam_count }}
                                    <small class="text-success">({{ $performer->passed_count }} ✓)</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ round($performer->avg_score, 1) }}%</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">{{ get_phrase('Nincs adat') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Difficult Questions -->
        <div class="col-md-6">
            <div class="table-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fi-rr-interrogation me-2"></i>{{ get_phrase('Legnehezebb kérdések') }}</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ get_phrase('Kérdés') }}</th>
                                <th class="text-center" style="width: 100px;">{{ get_phrase('Helyes %') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($difficultQuestions as $item)
                            <tr>
                                <td>
                                    <span title="{{ $item['question']->question }}">
                                        {{ Str::limit($item['question']->question, 50) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $item['total'] }} válasz</small>
                                </td>
                                <td>
                                    <div class="difficulty-bar">
                                        <div class="difficulty-fill" style="width: {{ $item['rate'] }}%; background: {{ $item['rate'] < 30 ? '#dc3545' : ($item['rate'] < 60 ? '#ffc107' : '#28a745') }};"></div>
                                    </div>
                                    <small class="d-block text-center mt-1">{{ $item['rate'] }}%</small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">{{ get_phrase('Nincs elegendő adat') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Exam Performance Table -->
    @if($passRateByExam->count() > 0)
    <div class="table-card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fi-rr-diploma me-2"></i>{{ get_phrase('Vizsgák teljesítménye') }}</h5>
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>{{ get_phrase('Vizsga') }}</th>
                            <th class="text-center">{{ get_phrase('Vizsgázók') }}</th>
                            <th class="text-center">{{ get_phrase('Sikeres') }}</th>
                            <th class="text-center">{{ get_phrase('Sikertelen') }}</th>
                            <th class="text-center">{{ get_phrase('Sikerességi %') }}</th>
                            <th class="text-center">{{ get_phrase('Átlag %') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($passRateByExam as $examData)
                        <tr>
                            <td><strong>{{ $examData->exam->title ?? 'N/A' }}</strong></td>
                            <td class="text-center">{{ $examData->total }}</td>
                            <td class="text-center text-success">{{ $examData->passed_count }}</td>
                            <td class="text-center text-danger">{{ $examData->total - $examData->passed_count }}</td>
                            <td class="text-center">
                                <div class="progress progress-thin">
                                    <div class="progress-bar bg-success" style="width: {{ $examData->total > 0 ? ($examData->passed_count / $examData->total) * 100 : 0 }}%"></div>
                                </div>
                                <small>{{ $examData->total > 0 ? round(($examData->passed_count / $examData->total) * 100, 1) : 0 }}%</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ round($examData->avg_score, 1) }}%</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.exam_result.index', $examData->exam_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fi-rr-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Daily Trend Chart
    const dailyTrendCtx = document.getElementById('dailyTrendChart').getContext('2d');
    new Chart(dailyTrendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($dailyTrend->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('m.d'))) !!},
            datasets: [{
                label: 'Összes',
                data: {!! json_encode($dailyTrend->pluck('total')) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Sikeres',
                data: {!! json_encode($dailyTrend->pluck('passed')) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Pass Rate Pie Chart
    const passRateCtx = document.getElementById('passRateChart').getContext('2d');
    new Chart(passRateCtx, {
        type: 'doughnut',
        data: {
            labels: ['Sikeres', 'Sikertelen'],
            datasets: [{
                data: [{{ $passedAttempts }}, {{ $failedAttempts }}],
                backgroundColor: ['#28a745', '#dc3545'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Score Distribution Chart
    const scoreDistCtx = document.getElementById('scoreDistributionChart').getContext('2d');
    const scoreRanges = ['0-9%', '10-19%', '20-29%', '30-39%', '40-49%', '50-59%', '60-69%', '70-79%', '80-89%', '90-100%'];
    const scoreCounts = new Array(10).fill(0);
    @foreach($scoreDistribution as $dist)
        scoreCounts[{{ (int)($dist->score_range / 10) }}] = {{ $dist->count }};
    @endforeach

    new Chart(scoreDistCtx, {
        type: 'bar',
        data: {
            labels: scoreRanges,
            datasets: [{
                label: 'Vizsgázók száma',
                data: scoreCounts,
                backgroundColor: scoreCounts.map((_, i) => i < 5 ? '#dc3545' : (i < 7 ? '#ffc107' : '#28a745')),
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Group Performance Chart
    const groupCtx = document.getElementById('groupPerformanceChart').getContext('2d');
    new Chart(groupCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($passRateByGroup->pluck('group_name')) !!},
            datasets: [{
                label: 'Átlag %',
                data: {!! json_encode($passRateByGroup->pluck('avg_score')->map(fn($s) => round($s, 1))) !!},
                backgroundColor: '#667eea',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true, max: 100 }
            }
        }
    });
});
</script>
@endpush
