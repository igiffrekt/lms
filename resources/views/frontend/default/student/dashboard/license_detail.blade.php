@extends('layouts.default')
@push('title', get_phrase('Licenc részletei'))
@push('meta')@endpush
@push('css')@endpush
@section('content')
    <!------------ License Detail Area Start  ------------>
    <section class="course-content py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">{{ get_phrase('Kezdolap') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ get_phrase('Licenc részletei') }}</li>
                </ol>
            </nav>

            <div class="row">
                <!-- License Info Card -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h3 class="fw-bold mb-2">{{ $license->licenseType->name }}</h3>
                                    <p class="text-muted mb-0">{{ $license->licenseType->description }}</p>
                                </div>
                                @if($license->computed_status === 'valid')
                                    <span class="badge bg-success fs-6">{{ get_phrase('Aktív') }}</span>
                                @elseif($license->computed_status === 'expiring_soon')
                                    <span class="badge bg-warning text-dark fs-6">{{ get_phrase('Hamarosan lejár') }}</span>
                                @elseif($license->computed_status === 'expired')
                                    <span class="badge bg-danger fs-6">{{ get_phrase('Lejárt') }}</span>
                                @elseif($license->computed_status === 'suspended')
                                    <span class="badge bg-secondary fs-6">{{ get_phrase('Felfüggesztve') }}</span>
                                @endif
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small mb-1">{{ get_phrase('Érvényesség kezdete') }}</label>
                                    <p class="fw-semibold mb-0">
                                        <i class="fi-rr-calendar-check me-2 text-success"></i>
                                        {{ $license->valid_from->format('Y. m. d.') }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small mb-1">{{ get_phrase('Érvényesség vége') }}</label>
                                    <p class="fw-semibold mb-0">
                                        <i class="fi-rr-calendar-exclamation me-2 text-danger"></i>
                                        {{ $license->valid_until->format('Y. m. d.') }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small mb-1">{{ get_phrase('Megújítási időszak') }}</label>
                                    <p class="fw-semibold mb-0">
                                        <i class="fi-rr-refresh me-2 text-info"></i>
                                        {{ $license->licenseType->renewal_period_months }} {{ get_phrase('hónap') }}
                                    </p>
                                </div>
                                @if($license->renewed_at)
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted small mb-1">{{ get_phrase('Utolsó megújítás') }}</label>
                                        <p class="fw-semibold mb-0">
                                            <i class="fi-rr-time-past me-2 text-primary"></i>
                                            {{ $license->renewed_at->format('Y. m. d.') }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <!-- Credit Progress -->
                            <div class="mb-3">
                                <h5 class="fw-bold mb-3">{{ get_phrase('Kreditpont teljesítmény') }}</h5>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>{{ get_phrase('Szerzett pontok') }}</span>
                                    <span class="fw-bold fs-4">
                                        {{ $license->earned_credit_points }} / {{ $license->licenseType->credit_points_required }}
                                    </span>
                                </div>
                                <div class="progress mb-3" style="height: 25px;">
                                    @php
                                        $progressPercentage = $license->progress_percentage;
                                        $progressColor = 'bg-primary';
                                        if ($progressPercentage >= 100) {
                                            $progressColor = 'bg-success';
                                        } elseif ($license->computed_status === 'expired') {
                                            $progressColor = 'bg-danger';
                                        }
                                    @endphp
                                    <div class="progress-bar {{ $progressColor }}"
                                         role="progressbar"
                                         style="width: {{ min($progressPercentage, 100) }}%"
                                         aria-valuenow="{{ $progressPercentage }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                        {{ number_format($progressPercentage, 0) }}%
                                    </div>
                                </div>

                                @if($progressPercentage >= 100)
                                    <div class="alert alert-success d-flex align-items-center" role="alert">
                                        <i class="fi-rr-check-circle fs-4 me-3"></i>
                                        <div>
                                            <strong>{{ get_phrase('Gratulálunk!') }}</strong><br>
                                            {{ get_phrase('Teljesítette a megújításhoz szükséges kreditpontokat.') }}
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-info d-flex align-items-center" role="alert">
                                        <i class="fi-rr-info fs-4 me-3"></i>
                                        <div>
                                            {{ get_phrase('Még') }} <strong>{{ $license->remaining_points }}</strong>
                                            {{ get_phrase('kreditpont szükséges a megújításhoz.') }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Credit Transaction History -->
                    @if($license->creditPointTransactions && $license->creditPointTransactions->count() > 0)
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">{{ get_phrase('Kreditpont előzmények') }}</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>{{ get_phrase('Dátum') }}</th>
                                                <th>{{ get_phrase('Tevékenység') }}</th>
                                                <th class="text-end">{{ get_phrase('Pontok') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($license->creditPointTransactions as $transaction)
                                                <tr>
                                                    <td>{{ $transaction->created_at->format('Y. m. d.') }}</td>
                                                    <td>
                                                        @if($transaction->course)
                                                            <i class="fi-rr-book-alt me-2"></i>
                                                            {{ $transaction->course->title }}
                                                        @else
                                                            <i class="fi-rr-star me-2"></i>
                                                            {{ $transaction->description ?? get_phrase('Kreditpont jóváírás') }}
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <span class="badge bg-success">
                                                            +{{ $transaction->points }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">{{ get_phrase('Műveletek') }}</h6>
                            <a href="{{ route('my.courses') }}" class="btn btn-primary w-100 mb-2">
                                <i class="fi-rr-book-alt me-2"></i>
                                {{ get_phrase('Tanfolyamok böngészése') }}
                            </a>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary w-100">
                                <i class="fi-rr-arrow-left me-2"></i>
                                {{ get_phrase('Vissza a kezdőlapra') }}
                            </a>
                        </div>
                    </div>

                    <!-- Help Card -->
                    <div class="card border-0 shadow-sm bg-light">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">
                                <i class="fi-rr-interrogation me-2"></i>
                                {{ get_phrase('Segítség') }}
                            </h6>
                            <p class="small text-muted mb-3">
                                {{ get_phrase('A kreditpontokat tanfolyamok elvégzésével szerezheti meg. A megújításhoz az előírt pontszámot el kell érnie az érvényességi időszak végéig.') }}
                            </p>
                            <a href="#" class="text-decoration-none small">
                                {{ get_phrase('További információ') }} →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ License Detail Area End  ------------>
@endsection
@push('js')@endpush
