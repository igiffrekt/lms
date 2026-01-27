@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ get_phrase('Keretbesorolasi elozmeny') }}: {{ $user->name }}</h4>
                <a href="{{ route('admin.tier.assignments') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> {{ get_phrase('Vissza') }}
                </a>
            </div>
            <div class="card-body">
                @if($history->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Keret') }}</th>
                                    <th>{{ get_phrase('Hozzarendelve') }}</th>
                                    <th>{{ get_phrase('Ervenyesseg vege') }}</th>
                                    <th>{{ get_phrase('Allapot') }}</th>
                                    <th>{{ get_phrase('Hozzarendelte') }}</th>
                                    <th>{{ get_phrase('Megjegyzes') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($history as $assignment)
                                    <tr>
                                        <td>
                                            <strong>{{ $assignment->tier->name }}</strong>
                                        </td>
                                        <td>{{ $assignment->assigned_at->format('Y.m.d') }}</td>
                                        <td>
                                            @if($assignment->valid_until)
                                                {{ $assignment->valid_until->format('Y.m.d') }}
                                            @else
                                                <span class="badge bg-success">{{ get_phrase('Jelenlegi') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($assignment->valid_until === null)
                                                <span class="badge bg-success">{{ get_phrase('Aktiv') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ get_phrase('Lejart') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($assignment->assignedBy)
                                                {{ $assignment->assignedBy->name }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($assignment->notes)
                                                {{ $assignment->notes }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        {{ get_phrase('Nincs keretbesorolasi elozmeny') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
