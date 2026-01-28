@extends('layouts.admin')
@push('title', get_phrase('Import elonezet'))
@push('meta')@endpush
@push('css')
<style>
    .error-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .error-item {
        background: #fff5f5;
        border-left: 4px solid #dc3545;
        padding: 8px 12px;
        margin-bottom: 4px;
        border-radius: 0 4px 4px 0;
    }
    .preview-table td {
        vertical-align: middle;
    }
    .question-text {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .summary-card {
        border-radius: 8px;
        padding: 20px;
        text-align: center;
    }
    .summary-card.success {
        background: #e8f5e9;
        border: 1px solid #a5d6a7;
    }
    .summary-card.danger {
        background: #ffebee;
        border: 1px solid #ef9a9a;
    }
    .summary-card .number {
        font-size: 36px;
        font-weight: bold;
    }
    .summary-card.success .number {
        color: #2e7d32;
    }
    .summary-card.danger .number {
        color: #c62828;
    }
</style>
@endpush

@section('content')
    <!-- Main section header and breadcrumb -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-eye me-2"></i>
                    <span>{{ get_phrase('Import elonezet') }}</span>
                </h4>
                <a href="{{ route('admin.exam_question.import') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-arrow-left"></span>
                    <span>{{ get_phrase('Vissza') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Summary Cards -->
        <div class="col-md-4 mb-3">
            <div class="summary-card success">
                <div class="number">{{ count($valid) }}</div>
                <div class="text-muted">{{ get_phrase('Ervenyes kerdes') }}</div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="summary-card danger">
                <div class="number">{{ count($errors) }}</div>
                <div class="text-muted">{{ get_phrase('Hibas sor') }}</div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="summary-card" style="background: #f5f5f5; border: 1px solid #ddd;">
                <div class="number" style="color: #333;">{{ $total }}</div>
                <div class="text-muted">{{ get_phrase('Osszes sor') }}</div>
            </div>
        </div>
    </div>

    <!-- Errors Section -->
    @if(count($errors) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <h5 class="text-danger mb-3">
                        <i class="fi-rr-exclamation me-2"></i>
                        {{ get_phrase('Hibak') }} ({{ count($errors) }})
                    </h5>
                    <div class="error-list">
                        @foreach($errors as $error)
                            <div class="error-item">
                                <i class="fi-rr-cross-circle text-danger me-2"></i>
                                {{ $error }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Valid Questions Preview -->
    @if(count($valid) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <h5 class="text-success mb-3">
                        <i class="fi-rr-check-circle me-2"></i>
                        {{ get_phrase('Importalhato kerdesek') }} ({{ count($valid) }})
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-striped preview-table">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Sor') }}</th>
                                    <th>{{ get_phrase('Kategoria') }}</th>
                                    <th>{{ get_phrase('Kerdes') }}</th>
                                    <th>{{ get_phrase('Tipus') }}</th>
                                    <th>{{ get_phrase('Nehezseg') }}</th>
                                    <th>{{ get_phrase('Pont') }}</th>
                                    <th>{{ get_phrase('Publikus') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($valid as $row)
                                    <tr>
                                        <td>{{ $row['row_num'] }}</td>
                                        <td>{{ $row['category_name'] }}</td>
                                        <td class="question-text" title="{{ $row['title'] }}">
                                            {{ Str::limit($row['title'], 50) }}
                                        </td>
                                        <td>
                                            @switch($row['type'])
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
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $row['difficulty'])
                                                    <i class="fi-rr-star text-warning"></i>
                                                @else
                                                    <i class="fi-rr-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </td>
                                        <td>{{ $row['points'] }}</td>
                                        <td>
                                            @if($row['is_public'])
                                                <span class="badge bg-success">{{ get_phrase('Igen') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ get_phrase('Nem') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            @if(count($valid) > 0)
                                {{ get_phrase('Importalas inditasaval') }} <strong>{{ count($valid) }}</strong> {{ get_phrase('kerdes kerul a kerdesbank-ba.') }}
                            @else
                                {{ get_phrase('Nincs importalhato kerdes. Javitsd a hibakat es toltsd fel ujra.') }}
                            @endif
                        </div>
                        <div class="d-flex gap-3">
                            <a href="{{ route('admin.exam_question.import') }}" class="btn ol-btn-outline-secondary">
                                <i class="fi-rr-refresh me-2"></i>
                                {{ get_phrase('Uj fajl') }}
                            </a>
                            @if(count($valid) > 0)
                                <form action="{{ route('admin.exam_question.import.execute') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn ol-btn-primary" onclick="return confirm('{{ get_phrase('Biztosan importalod a kerdeseket?') }}')">
                                        <i class="fi-rr-check me-2"></i>
                                        {{ get_phrase('Importalas inditasa') }} ({{ count($valid) }})
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn ol-btn-primary" disabled>
                                    <i class="fi-rr-check me-2"></i>
                                    {{ get_phrase('Importalas inditasa') }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')@endpush
