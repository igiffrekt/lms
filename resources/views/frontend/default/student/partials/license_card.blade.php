<div class="col-lg-4 col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100
        @if($license->computed_status === 'valid') border-start border-success border-4
        @elseif($license->computed_status === 'expiring_soon') border-start border-warning border-4
        @elseif($license->computed_status === 'expired') border-start border-danger border-4
        @else border-start border-secondary border-4
        @endif">
        <div class="card-body">
            <!-- License Header -->
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="card-title fw-bold mb-1">{{ $license->licenseType->name }}</h5>
                    <small class="text-muted">
                        @if($license->computed_status === 'valid')
                            <span class="badge bg-success">{{ get_phrase('Aktív') }}</span>
                        @elseif($license->computed_status === 'expiring_soon')
                            <span class="badge bg-warning text-dark">{{ get_phrase('Hamarosan lejár') }}</span>
                        @elseif($license->computed_status === 'expired')
                            <span class="badge bg-danger">{{ get_phrase('Lejárt') }}</span>
                        @elseif($license->computed_status === 'suspended')
                            <span class="badge bg-secondary">{{ get_phrase('Felfüggesztve') }}</span>
                        @endif
                    </small>
                </div>
                <i class="fi-rr-id-badge fs-3 text-muted"></i>
            </div>

            <!-- Validity Period -->
            <div class="mb-3">
                <p class="text-muted mb-1 small">
                    <i class="fi-rr-calendar me-1"></i>
                    {{ get_phrase('Érvényes') }}:
                </p>
                <p class="mb-0 fw-semibold">
                    {{ $license->valid_from->format('Y.m.d') }} - {{ $license->valid_until->format('Y.m.d') }}
                </p>
                @if($license->computed_status === 'expiring_soon')
                    @php
                        $daysLeft = \Carbon\Carbon::today()->diffInDays($license->valid_until, false);
                    @endphp
                    <small class="text-warning">
                        <i class="fi-rr-exclamation me-1"></i>
                        {{ $daysLeft }} {{ get_phrase('nap múlva lejár') }}
                    </small>
                @endif
            </div>

            <!-- Credit Progress -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">
                        <i class="fi-rr-star me-1"></i>
                        {{ get_phrase('Kreditpontok') }}:
                    </span>
                    <span class="fw-bold">
                        {{ $license->earned_credit_points }} / {{ $license->licenseType->credit_points_required }}
                    </span>
                </div>

                <!-- Progress Bar -->
                <div class="progress" style="height: 8px;">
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
                    </div>
                </div>

                <!-- Status Message -->
                <div class="mt-2">
                    @if($progressPercentage >= 100)
                        <small class="text-success">
                            <i class="fi-rr-check-circle me-1"></i>
                            {{ get_phrase('Teljesítve!') }}
                        </small>
                    @else
                        <small class="text-muted">
                            <i class="fi-rr-info me-1"></i>
                            {{ get_phrase('Még') }}
                            <strong>{{ $license->remaining_points }}</strong>
                            {{ get_phrase('pont szükséges') }}
                        </small>
                    @endif
                </div>
            </div>

            <!-- Action Button -->
            <a href="{{ route('student.license.detail', $license->id) }}"
               class="btn btn-sm btn-outline-primary w-100">
                <i class="fi-rr-eye me-1"></i>
                {{ get_phrase('Részletek') }}
            </a>
        </div>
    </div>
</div>
