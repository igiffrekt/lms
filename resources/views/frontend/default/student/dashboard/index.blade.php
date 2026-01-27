@extends('layouts.default')
@push('title', get_phrase('Kezdolap'))
@push('meta')@endpush
@push('css')@endpush
@section('content')
    <!------------ Student Dashboard Area Start  ------------>
    <section class="course-content py-5">
        <div class="container">
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="g-title">{{ get_phrase('Kezdolap') }}</h2>
                    <p class="text-muted">{{ get_phrase('Licenceim és tanulási előrehaladásom') }}</p>
                </div>
            </div>

            <!-- Stats Summary Cards -->
            <div class="row mb-5">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <i class="fi-rr-id-badge fs-2 text-primary"></i>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $stats['total_licenses'] }}</h3>
                            <p class="text-muted mb-0 small">{{ get_phrase('Összes licenc') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <i class="fi-rr-check-circle fs-2 text-success"></i>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $stats['active_licenses'] }}</h3>
                            <p class="text-muted mb-0 small">{{ get_phrase('Aktív licenc') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <i class="fi-rr-time-forward fs-2 {{ $stats['expiring_soon'] > 0 ? 'text-warning' : 'text-secondary' }}"></i>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $stats['expiring_soon'] }}</h3>
                            <p class="text-muted mb-0 small">{{ get_phrase('Hamarosan lejár') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <i class="fi-rr-star fs-2 text-info"></i>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $stats['total_earned_points'] }}</h3>
                            <p class="text-muted mb-0 small">{{ get_phrase('Összesen szerzett pont') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Licenses Section -->
            <div class="row">
                <div class="col-12">
                    <h4 class="g-title mb-4">{{ get_phrase('Licenceim') }}</h4>

                    @if($licenses->count() > 0)
                        <div class="row">
                            @foreach($licenses as $license)
                                @include('frontend.default.student.partials.license_card', ['license' => $license])
                            @endforeach
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="fi-rr-info-circle fs-1 text-muted mb-3"></i>
                                <h5 class="mb-3">{{ get_phrase('Nincs aktív licenced') }}</h5>
                                <p class="text-muted mb-0">
                                    {{ get_phrase('Jelenleg nincs hozzárendelt licenc. Kérjük, vegye fel a kapcsolatot az adminisztrátorral licenc megszerzéséhez.') }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <h4 class="g-title mb-4">{{ get_phrase('Gyors hivatkozások') }}</h4>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('my.courses') }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 hover-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="fi-rr-book-alt fs-2 text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-1">{{ get_phrase('Tanfolyamok') }}</h6>
                                                <p class="text-muted mb-0 small">{{ get_phrase('Tanfolyamaim megtekintése') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('my.profile') }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 hover-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="fi-rr-user fs-2 text-success me-3"></i>
                                            <div>
                                                <h6 class="mb-1">{{ get_phrase('Profilom') }}</h6>
                                                <p class="text-muted mb-0 small">{{ get_phrase('Profil szerkesztése') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('purchase.history') }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 hover-shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="fi-rr-receipt fs-2 text-info me-3"></i>
                                            <div>
                                                <h6 class="mb-1">{{ get_phrase('Vásárlások') }}</h6>
                                                <p class="text-muted mb-0 small">{{ get_phrase('Vásárlási előzmények') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!------------ Student Dashboard Area End  ------------>
@endsection
@push('js')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
</style>
@endpush
