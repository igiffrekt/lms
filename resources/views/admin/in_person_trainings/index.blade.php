@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ get_phrase('Szemelyes kepzesek') }}</h4>
                <a href="{{ route('admin.in.person.training.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus"></i> {{ get_phrase('Uj kepzes') }}
                </a>
            </div>
            <div class="card-body">
                @if($trainings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Cim') }}</th>
                                    <th>{{ get_phrase('Idopont') }}</th>
                                    <th>{{ get_phrase('Helyszin') }}</th>
                                    <th>{{ get_phrase('Jelentkezok') }}</th>
                                    <th>{{ get_phrase('Kreditpont') }}</th>
                                    <th>{{ get_phrase('Statusz') }}</th>
                                    <th>{{ get_phrase('Muvelet') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trainings as $training)
                                    <tr>
                                        <td><strong>{{ $training->title }}</strong></td>
                                        <td>
                                            {{ $training->starts_at->format('Y.m.d H:i') }}
                                            <br>
                                            <small class="text-muted">{{ $training->ends_at->format('H:i') }}-ig</small>
                                        </td>
                                        <td>{{ $training->location ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $training->registrations_count }}</span>
                                            @if($training->max_participants)
                                                / {{ $training->max_participants }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($training->credit_points > 0)
                                                <span class="badge bg-success">{{ $training->credit_points }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($training->status === 'scheduled')
                                                <span class="badge bg-primary">{{ get_phrase('Tervezett') }}</span>
                                            @elseif($training->status === 'ongoing')
                                                <span class="badge bg-warning">{{ get_phrase('Folyamatban') }}</span>
                                            @elseif($training->status === 'completed')
                                                <span class="badge bg-success">{{ get_phrase('Befejezett') }}</span>
                                            @elseif($training->status === 'cancelled')
                                                <span class="badge bg-danger">{{ get_phrase('Torolve') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.in.person.training.registrations', $training->id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="{{ get_phrase('Jelentkezok') }}">
                                                <i class="bi bi-people"></i>
                                            </a>
                                            <a href="{{ route('admin.in.person.training.edit', $training->id) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="{{ get_phrase('Szerkesztes') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('admin.in.person.training.delete', $training->id) }}"
                                               class="btn btn-sm btn-outline-danger"
                                               title="{{ get_phrase('Torles') }}"
                                               onclick="return confirm('{{ get_phrase('Biztosan torli?') }}')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $trainings->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        {{ get_phrase('Nincsenek kepzesek') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
