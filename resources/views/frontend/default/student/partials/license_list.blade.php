{{-- Alternative list view component for compact display --}}
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>{{ get_phrase('Licenc') }}</th>
                <th>{{ get_phrase('Érvényesség') }}</th>
                <th>{{ get_phrase('Előrehaladás') }}</th>
                <th>{{ get_phrase('Státusz') }}</th>
                <th>{{ get_phrase('Műveletek') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($licenses as $license)
                <tr>
                    <td>
                        <strong>{{ $license->licenseType->name }}</strong>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $license->valid_from->format('Y.m.d') }} -<br>
                            {{ $license->valid_until->format('Y.m.d') }}
                        </small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 me-2" style="height: 6px; min-width: 80px;">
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
                            <small class="text-muted">
                                {{ $license->earned_credit_points }}/{{ $license->licenseType->credit_points_required }}
                            </small>
                        </div>
                    </td>
                    <td>
                        @if($license->computed_status === 'valid')
                            <span class="badge bg-success">{{ get_phrase('Aktív') }}</span>
                        @elseif($license->computed_status === 'expiring_soon')
                            <span class="badge bg-warning text-dark">{{ get_phrase('Hamarosan lejár') }}</span>
                        @elseif($license->computed_status === 'expired')
                            <span class="badge bg-danger">{{ get_phrase('Lejárt') }}</span>
                        @elseif($license->computed_status === 'suspended')
                            <span class="badge bg-secondary">{{ get_phrase('Felfüggesztve') }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('student.license.detail', $license->id) }}"
                           class="btn btn-sm btn-outline-primary">
                            {{ get_phrase('Részletek') }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        {{ get_phrase('Nincs aktív licenced') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
