@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ get_phrase('Kepzes reszletei') }}</h4>
                <a href="{{ route('admin.in.person.trainings') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> {{ get_phrase('Vissza') }}
                </a>
            </div>
            <div class="card-body">
                <h5>{{ $training->title }}</h5>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p><strong>{{ get_phrase('Idopont') }}:</strong>
                            {{ $training->starts_at->format('Y.m.d H:i') }} - {{ $training->ends_at->format('H:i') }}
                        </p>
                        <p><strong>{{ get_phrase('Helyszin') }}:</strong> {{ $training->location ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>{{ get_phrase('Kreditpont') }}:</strong> {{ $training->credit_points }}</p>
                        <p><strong>{{ get_phrase('Jelentkezok') }}:</strong>
                            {{ $training->registrations->count() }}
                            @if($training->max_participants)
                                / {{ $training->max_participants }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>{{ get_phrase('Jelentkezok') }} ({{ $training->registrations->count() }})</h4>
            </div>
            <div class="card-body">
                @if($training->registrations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Felhasznalo') }}</th>
                                    <th>{{ get_phrase('Email') }}</th>
                                    <th>{{ get_phrase('Jelentkezes') }}</th>
                                    <th>{{ get_phrase('Statusz') }}</th>
                                    <th>{{ get_phrase('Muvelet') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($training->registrations as $registration)
                                    <tr>
                                        <td>{{ $registration->user->name }}</td>
                                        <td>{{ $registration->user->email }}</td>
                                        <td>{{ $registration->registered_at->format('Y.m.d H:i') }}</td>
                                        <td>
                                            @if($registration->status === 'registered')
                                                <span class="badge bg-primary">{{ get_phrase('Jelentkezve') }}</span>
                                            @elseif($registration->status === 'completed')
                                                <span class="badge bg-success">{{ get_phrase('Teljesitve') }}</span>
                                                @if($registration->completed_at)
                                                    <br><small class="text-muted">{{ $registration->completed_at->format('Y.m.d H:i') }}</small>
                                                @endif
                                            @elseif($registration->status === 'attended')
                                                <span class="badge bg-info">{{ get_phrase('Resztvett') }}</span>
                                            @elseif($registration->status === 'cancelled')
                                                <span class="badge bg-secondary">{{ get_phrase('Visszavonva') }}</span>
                                            @elseif($registration->status === 'no_show')
                                                <span class="badge bg-warning">{{ get_phrase('Nem jelent meg') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($registration->status === 'registered' || $registration->status === 'attended')
                                                <form action="{{ route('admin.in.person.training.complete', $registration->id) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success"
                                                            title="{{ get_phrase('Teljesites rogzitese') }}">
                                                        <i class="bi bi-check-circle"></i> {{ get_phrase('Teljesitve') }}
                                                    </button>
                                                </form>
                                            @endif

                                            @if($registration->status === 'registered')
                                                <form action="{{ route('admin.in.person.training.attended', $registration->id) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-info"
                                                            title="{{ get_phrase('Reszvetel jelzes') }}">
                                                        <i class="bi bi-person-check"></i> {{ get_phrase('Resztvett') }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.in.person.training.no.show', $registration->id) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-warning"
                                                            title="{{ get_phrase('Nem jelent meg') }}">
                                                        <i class="bi bi-x-circle"></i> {{ get_phrase('Nem jelent meg') }}
                                                    </button>
                                                </form>
                                            @endif

                                            @if($registration->status === 'completed')
                                                <span class="text-success">
                                                    <i class="bi bi-award"></i>
                                                    {{ get_phrase('Kreditpont jovairva') }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        {{ get_phrase('Meg nincs jelentkezo') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
