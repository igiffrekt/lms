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
                <h3 class="mb-4">{{ get_phrase('Kepzes jelentkezeseink') }}</h3>

                @if($registrations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Kepzes') }}</th>
                                    <th>{{ get_phrase('Idopont') }}</th>
                                    <th>{{ get_phrase('Statusz') }}</th>
                                    <th>{{ get_phrase('Jelentkezes') }}</th>
                                    <th>{{ get_phrase('Kreditpont') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrations as $registration)
                                    <tr>
                                        <td>
                                            <strong>{{ $registration->training->title }}</strong>
                                            @if($registration->training->location)
                                                <br>
                                                <small class="text-muted">
                                                    <i class="bi bi-geo-alt"></i> {{ $registration->training->location }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $registration->training->starts_at->format('Y.m.d H:i') }}
                                            <br>
                                            <small class="text-muted">{{ $registration->training->ends_at->format('H:i') }}-ig</small>
                                        </td>
                                        <td>
                                            @if($registration->status === 'registered')
                                                <span class="badge bg-primary">{{ get_phrase('Jelentkezve') }}</span>
                                            @elseif($registration->status === 'completed')
                                                <span class="badge bg-success">{{ get_phrase('Teljesitve') }}</span>
                                            @elseif($registration->status === 'attended')
                                                <span class="badge bg-info">{{ get_phrase('Resztvett') }}</span>
                                            @elseif($registration->status === 'cancelled')
                                                <span class="badge bg-secondary">{{ get_phrase('Visszavonva') }}</span>
                                            @elseif($registration->status === 'no_show')
                                                <span class="badge bg-warning">{{ get_phrase('Nem jelent meg') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $registration->registered_at->format('Y.m.d') }}</td>
                                        <td>
                                            @if($registration->training->credit_points > 0)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-award"></i> {{ $registration->training->credit_points }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $registrations->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        {{ get_phrase('Meg nem jelentkeztel egy kepzesre sem') }}
                    </div>

                    <a href="{{ route('in.person.trainings') }}" class="btn btn-primary">
                        <i class="bi bi-search"></i> {{ get_phrase('Elerheto kepzesek') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- End Main Content -->

@endsection
