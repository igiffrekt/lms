@extends('layouts.default')
@section('content')

@include('frontend.default.student.banner')

<!-- Start Main Content -->
<div class="main-content my-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-3 mb-lg-0">
                @include('frontend.default.student.left_sidebar')
            </div>

            <div class="col-lg-9">
                <h3 class="mb-4">{{ get_phrase('Szemelyes kepzesek') }}</h3>

                @if($trainings->count() > 0)
                    <div class="row">
                        @foreach($trainings as $training)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $training->title }}</h5>

                                        @if($training->description)
                                            <p class="card-text text-muted small">{{ Str::limit($training->description, 100) }}</p>
                                        @endif

                                        <div class="mb-2">
                                            <i class="bi bi-calendar-event"></i>
                                            <strong>{{ get_phrase('Kezdes') }}:</strong>
                                            {{ $training->starts_at->format('Y.m.d H:i') }}
                                        </div>

                                        <div class="mb-2">
                                            <i class="bi bi-clock"></i>
                                            <strong>{{ get_phrase('Vege') }}:</strong>
                                            {{ $training->ends_at->format('Y.m.d H:i') }}
                                        </div>

                                        @if($training->location)
                                            <div class="mb-2">
                                                <i class="bi bi-geo-alt"></i>
                                                <strong>{{ get_phrase('Helyszin') }}:</strong>
                                                {{ $training->location }}
                                            </div>
                                        @endif

                                        @if($training->credit_points > 0)
                                            <div class="mb-2">
                                                <i class="bi bi-award"></i>
                                                <strong>{{ get_phrase('Kreditpont') }}:</strong>
                                                {{ $training->credit_points }}
                                            </div>
                                        @endif

                                        @if($training->max_participants !== null)
                                            <div class="mb-3">
                                                <i class="bi bi-people"></i>
                                                <strong>{{ get_phrase('Szabad helyek') }}:</strong>
                                                @if($training->available_spots > 0)
                                                    <span class="badge bg-success">{{ $training->available_spots }} / {{ $training->max_participants }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ get_phrase('Betelt') }}</span>
                                                @endif
                                            </div>
                                        @endif

                                        @if($myRegistrations->contains($training->id))
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                <i class="bi bi-check-circle"></i> {{ get_phrase('Jelentkezve') }}
                                            </button>

                                            <form action="{{ route('in.person.training.cancel', $training->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('{{ get_phrase('Biztosan visszavonod a jelentkezest?') }}')">
                                                    {{ get_phrase('Visszavonas') }}
                                                </button>
                                            </form>
                                        @else
                                            @if($training->available_spots === null || $training->available_spots > 0)
                                                <form action="{{ route('in.person.training.register', $training->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-person-plus"></i> {{ get_phrase('Jelentkezes') }}
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-secondary btn-sm" disabled>
                                                    {{ get_phrase('Betelt') }}
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $trainings->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        {{ get_phrase('Jelenleg nincsenek elerheto szemelyes kepzesek') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- End Main Content -->

@endsection
