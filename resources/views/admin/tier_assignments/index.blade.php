@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ get_phrase('Keretbesorolasok') }}</h4>
                <a href="{{ route('admin.tiers') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-gear"></i> {{ get_phrase('Keretek kezelese') }}
                </a>
            </div>
            <div class="card-body">
                @if($users->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Felhasznalo') }}</th>
                                    <th>{{ get_phrase('Email') }}</th>
                                    <th>{{ get_phrase('Szerepkor') }}</th>
                                    <th>{{ get_phrase('Jelenlegi keret') }}</th>
                                    <th>{{ get_phrase('Uj keret hozzarendelese') }}</th>
                                    <th>{{ get_phrase('Muvelet') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if($user->role === 'student')
                                                <span class="badge bg-info">{{ get_phrase('Hallgato') }}</span>
                                            @elseif($user->role === 'instructor')
                                                <span class="badge bg-success">{{ get_phrase('Oktato') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->currentTier && $user->currentTier->tier)
                                                <span class="badge bg-primary">{{ $user->currentTier->tier->name }}</span>
                                            @else
                                                <span class="text-muted">{{ get_phrase('Nincs besorolva') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.tier.assignment.assign') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                <select name="tier_id" class="form-select form-select-sm d-inline-block" style="width: auto;">
                                                    <option value="">{{ get_phrase('Valassz keretet') }}</option>
                                                    @foreach($tiers as $tier)
                                                        <option value="{{ $tier->id }}"
                                                            @if($user->currentTier && $user->currentTier->tier_id == $tier->id) selected @endif>
                                                            {{ $tier->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary ms-2">
                                                    {{ get_phrase('Hozzarendel') }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.tier.assignment.history', $user->id) }}"
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-clock-history"></i> {{ get_phrase('Elozmeny') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $users->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        {{ get_phrase('Nincsenek felhasznalok') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
