@extends('layouts.admin')
@push('title', get_phrase('Megjegyzes reszletei'))
@push('meta')@endpush
@push('css')
<style>
    .status-badge.pending {
        background-color: #ffc107;
        color: #000;
    }
    .status-badge.reviewed {
        background-color: #0dcaf0;
        color: #000;
    }
    .status-badge.resolved {
        background-color: #198754;
        color: #fff;
    }
    .detail-card {
        border-left: 4px solid #0d6efd;
    }
    .question-card {
        border-left: 4px solid #6c757d;
        background: #f8f9fa;
    }
    .comment-card {
        border-left: 4px solid #ffc107;
        background: #fffbf0;
    }
</style>
@endpush

@section('content')
    <!-- Main section header -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-comment me-2"></i>
                    <span>{{ get_phrase('Megjegyzes reszletei') }} #{{ $comment->id }}</span>
                </h4>
                <a href="{{ route('admin.exam_comment.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-arrow-left"></span>
                    <span>{{ get_phrase('Vissza') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Question Card -->
            <div class="ol-card mb-3">
                <div class="ol-card-body p-4 question-card">
                    <h6 class="text-muted mb-3">
                        <i class="fi-rr-interrogation me-2"></i>
                        {{ get_phrase('Kerdes') }}
                    </h6>
                    <div class="p-3 bg-white rounded">
                        {!! $comment->question->title ?? '-' !!}
                    </div>
                    @if($comment->question && $comment->question->video_url)
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fi-rr-play-circle me-1"></i>
                                {{ get_phrase('Videoval') }}
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- User Comment Card -->
            <div class="ol-card mb-3">
                <div class="ol-card-body p-4 comment-card">
                    <h6 class="text-muted mb-3">
                        <i class="fi-rr-comment-alt me-2"></i>
                        {{ get_phrase('Felhasznalo megjegyzese') }}
                    </h6>
                    <div class="p-3 bg-white rounded">
                        {{ $comment->comment }}
                    </div>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fi-rr-user me-1"></i>
                            {{ $comment->user->name ?? '-' }} ({{ $comment->user->email ?? '-' }})
                        </small>
                        <small class="text-muted">
                            <i class="fi-rr-calendar me-1"></i>
                            {{ $comment->created_at->format('Y.m.d H:i') }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Response Form -->
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <h6 class="mb-3">
                        <i class="fi-rr-edit me-2"></i>
                        {{ get_phrase('Admin valasz') }}
                    </h6>
                    <form action="{{ route('admin.exam_comment.respond', $comment->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label ol-form-label">{{ get_phrase('Valasz') }}</label>
                            <textarea name="admin_response" class="form-control ol-form-control" rows="4"
                                      placeholder="{{ get_phrase('Irj valaszt a felhasznalonak (opcionalis)...') }}">{{ old('admin_response', $comment->admin_response) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label ol-form-label">{{ get_phrase('Statusz') }}</label>
                            <select name="status" class="form-control ol-form-control">
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" {{ $comment->status === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn ol-btn-primary">
                                <i class="fi-rr-disk me-1"></i>
                                {{ get_phrase('Mentes') }}
                            </button>
                            <a href="{{ route('admin.exam_comment.index') }}" class="btn ol-btn-secondary">
                                {{ get_phrase('Megse') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Info Card -->
            <div class="ol-card mb-3">
                <div class="ol-card-body p-4 detail-card">
                    <h6 class="mb-3">{{ get_phrase('Informaciok') }}</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3">
                            <small class="text-muted d-block">{{ get_phrase('Statusz') }}</small>
                            <span class="badge status-badge {{ $comment->status }}">
                                {{ $statuses[$comment->status] ?? $comment->status }}
                            </span>
                        </li>
                        <li class="mb-3">
                            <small class="text-muted d-block">{{ get_phrase('Vizsga') }}</small>
                            <strong>{{ $comment->attempt->exam->title ?? '-' }}</strong>
                        </li>
                        <li class="mb-3">
                            <small class="text-muted d-block">{{ get_phrase('Vizsga probalkozas') }}</small>
                            <span>#{{ $comment->exam_attempt_id }}</span>
                        </li>
                        <li class="mb-3">
                            <small class="text-muted d-block">{{ get_phrase('Letrehozva') }}</small>
                            <span>{{ $comment->created_at->format('Y.m.d H:i:s') }}</span>
                        </li>
                        <li>
                            <small class="text-muted d-block">{{ get_phrase('Modositva') }}</small>
                            <span>{{ $comment->updated_at->format('Y.m.d H:i:s') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <h6 class="mb-3">{{ get_phrase('Gyors muveletek') }}</h6>
                    <div class="d-grid gap-2">
                        @if($comment->status !== 'reviewed')
                            <form action="{{ route('admin.exam_comment.respond', $comment->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="reviewed">
                                <button type="submit" class="btn ol-btn-outline-info w-100">
                                    <i class="fi-rr-check me-1"></i>
                                    {{ get_phrase('Atnezte jeloles') }}
                                </button>
                            </form>
                        @endif
                        @if($comment->status !== 'resolved')
                            <form action="{{ route('admin.exam_comment.respond', $comment->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="btn ol-btn-outline-success w-100">
                                    <i class="fi-rr-check-double me-1"></i>
                                    {{ get_phrase('Megoldva jeloles') }}
                                </button>
                            </form>
                        @endif
                        @if($comment->question)
                            <a href="{{ route('admin.exam_question.edit', $comment->question->id) }}" class="btn ol-btn-outline-primary">
                                <i class="fi-rr-edit me-1"></i>
                                {{ get_phrase('Kerdes szerkesztese') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
@include('admin.init')
@endpush
