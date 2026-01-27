@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ get_phrase('Keretek kezelese') }}</h4>
                <a href="{{ route('admin.tier.assignments') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> {{ get_phrase('Vissza') }}
                </a>
            </div>
            <div class="card-body">
                <!-- Create new tier form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>{{ get_phrase('Uj keret letrehozasa') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.tier.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-5">
                                    <label class="form-label">{{ get_phrase('Nev') }} *</label>
                                    <input type="text" name="name" class="form-control" required
                                           placeholder="pl. NB I, NB II, NB I/B">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">{{ get_phrase('Leiras') }}</label>
                                    <input type="text" name="description" class="form-control"
                                           placeholder="{{ get_phrase('Opcionalisan irj leirast') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-plus"></i> {{ get_phrase('Letrehoz') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Existing tiers list -->
                @if($tiers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ get_phrase('Nev') }}</th>
                                    <th>{{ get_phrase('Slug') }}</th>
                                    <th>{{ get_phrase('Leiras') }}</th>
                                    <th>{{ get_phrase('Sorrend') }}</th>
                                    <th>{{ get_phrase('Hozzarendelve') }}</th>
                                    <th>{{ get_phrase('Allapot') }}</th>
                                    <th>{{ get_phrase('Muvelet') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tiers as $tier)
                                    <tr>
                                        <td><strong>{{ $tier->name }}</strong></td>
                                        <td><code>{{ $tier->slug }}</code></td>
                                        <td>{{ $tier->description ?? '-' }}</td>
                                        <td>{{ $tier->sort_order }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $tier->tier_assignments_count }}</span>
                                        </td>
                                        <td>
                                            @if($tier->is_active)
                                                <span class="badge bg-success">{{ get_phrase('Aktiv') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ get_phrase('Inaktiv') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($tier->tier_assignments_count === 0)
                                                <a href="{{ route('admin.tier.delete', $tier->id) }}"
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('{{ get_phrase('Biztosan torli?') }}')">
                                                    <i class="bi bi-trash"></i> {{ get_phrase('Torles') }}
                                                </a>
                                            @else
                                                <span class="text-muted small">
                                                    {{ get_phrase('Nem torolheto (van hozzarendeles)') }}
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
                        {{ get_phrase('Nincsenek keretek letrehozva') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
