@extends('layouts.admin')
@push('title', get_phrase('Kerdes megjegyzesek'))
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
    .pending-alert {
        background: linear-gradient(135deg, #fff3cd, #ffeeba);
        border-left: 4px solid #ffc107;
    }
    .comment-text {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .question-text {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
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
                    <span>{{ get_phrase('Kerdes megjegyzesek') }}</span>
                </h4>
            </div>
        </div>
    </div>

    <!-- Pending Alert -->
    @if($pendingCount > 0)
        <div class="alert pending-alert mb-3 d-flex align-items-center">
            <i class="fi-rr-bell me-2 fs-4"></i>
            <div>
                <strong>{{ $pendingCount }}</strong> {{ get_phrase('feldolgozatlan megjegyzes var elbiralasra.') }}
            </div>
        </div>
    @endif

    <!-- Filters -->
    <div class="ol-card mb-3">
        <div class="ol-card-body p-3">
            <form action="{{ route('admin.exam_comment.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Statusz') }}</label>
                    <select name="status" class="form-control ol-form-control">
                        <option value="">{{ get_phrase('Minden statusz') }}</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label ol-form-label">{{ get_phrase('Kereses') }}</label>
                    <input type="text" name="search" class="form-control ol-form-control"
                           value="{{ request('search') }}" placeholder="{{ get_phrase('Megjegyzes szovegeben kereses...') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn ol-btn-primary w-100">{{ get_phrase('Szures') }}</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.exam_comment.index') }}" class="btn ol-btn-secondary w-100">{{ get_phrase('Alaphelyzet') }}</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Comments list -->
    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-3">
                    @if ($comments->count() > 0)
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mb-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Osszesen') . ': ' . $comments->total() . ' ' . get_phrase('megjegyzes') }}
                            </p>
                        </div>
                        <div class="table-responsive">
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 50px;">ID</th>
                                        <th scope="col" style="width: 150px;">{{ get_phrase('Kerdes') }}</th>
                                        <th scope="col" style="width: 120px;">{{ get_phrase('Felhasznalo') }}</th>
                                        <th scope="col" style="width: 120px;">{{ get_phrase('Vizsga') }}</th>
                                        <th scope="col">{{ get_phrase('Megjegyzes') }}</th>
                                        <th scope="col" style="width: 100px;">{{ get_phrase('Statusz') }}</th>
                                        <th scope="col" style="width: 100px;">{{ get_phrase('Datum') }}</th>
                                        <th scope="col" style="width: 100px;">{{ get_phrase('Muveletek') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($comments as $comment)
                                        <tr>
                                            <td>
                                                <span class="text-muted">#{{ $comment->id }}</span>
                                            </td>
                                            <td>
                                                <div class="question-text" title="{{ strip_tags($comment->question->title ?? '-') }}">
                                                    {{ Str::limit(strip_tags($comment->question->title ?? '-'), 30) }}
                                                </div>
                                            </td>
                                            <td>
                                                <span title="{{ $comment->user->email ?? '-' }}">
                                                    {{ $comment->user->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span title="{{ $comment->attempt->exam->title ?? '-' }}">
                                                    {{ Str::limit($comment->attempt->exam->title ?? '-', 20) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="comment-text" title="{{ $comment->comment }}">
                                                    {{ $comment->comment }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge status-badge {{ $comment->status }}">
                                                    {{ $statuses[$comment->status] ?? $comment->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $comment->created_at->format('Y.m.d H:i') }}</small>
                                            </td>
                                            <td>
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0);" onclick="showCommentDetail({{ $comment->id }})">
                                                                <i class="fi-rr-eye me-1"></i> {{ get_phrase('Reszletek') }}
                                                            </a>
                                                        </li>
                                                        @if($comment->status !== 'reviewed')
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:void(0);" onclick="updateStatus({{ $comment->id }}, 'reviewed')">
                                                                    <i class="fi-rr-check me-1"></i> {{ get_phrase('Atnezte jeloles') }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if($comment->status !== 'resolved')
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:void(0);" onclick="updateStatus({{ $comment->id }}, 'resolved')">
                                                                    <i class="fi-rr-check-double me-1"></i> {{ get_phrase('Megoldva jeloles') }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="confirmDelete({{ $comment->id }})">
                                                                <i class="fi-rr-trash me-1"></i> {{ get_phrase('Torles') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="admin-tInfo-pagi d-flex justify-content-between justify-content-center align-items-center flex-wrap gr-15 mt-3">
                            <p class="admin-tInfo">
                                {{ get_phrase('Megjelenit') . ': ' . $comments->count() . ' / ' . $comments->total() }}
                            </p>
                            {{ $comments->withQueryString()->links() }}
                        </div>
                    @else
                        @include('admin.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Comment Detail Modal -->
    <div class="modal fade" id="commentDetailModal" tabindex="-1" aria-labelledby="commentDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentDetailModalLabel">{{ get_phrase('Megjegyzes reszletei') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="commentDetailBody">
                    <!-- Content loaded via AJAX or JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ get_phrase('Bezaras') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
@include('admin.init')
<script>
    // Comment data for modal
    const commentsData = @json($comments->keyBy('id'));

    function showCommentDetail(commentId) {
        const comment = commentsData[commentId];
        if (!comment) return;

        const modalBody = document.getElementById('commentDetailBody');
        modalBody.innerHTML = `
            <div class="mb-4">
                <h6 class="text-muted">{{ get_phrase('Kerdes') }}:</h6>
                <div class="p-3 bg-light rounded">${comment.question?.title || '-'}</div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted">{{ get_phrase('Felhasznalo') }}:</h6>
                    <p>${comment.user?.name || '-'} (${comment.user?.email || '-'})</p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted">{{ get_phrase('Vizsga') }}:</h6>
                    <p>${comment.attempt?.exam?.title || '-'}</p>
                </div>
            </div>
            <div class="mb-4">
                <h6 class="text-muted">{{ get_phrase('Megjegyzes') }}:</h6>
                <div class="p-3 bg-warning bg-opacity-10 border border-warning rounded">${comment.comment}</div>
            </div>
            <div class="mb-4">
                <h6 class="text-muted">{{ get_phrase('Statusz') }}:</h6>
                <span class="badge status-badge ${comment.status}">${'{{ get_phrase("Feldolgozasra var") }}' === 'Feldolgozasra var' ? {'pending': '{{ get_phrase("Feldolgozasra var") }}', 'reviewed': '{{ get_phrase("Atnezte") }}', 'resolved': '{{ get_phrase("Megoldva") }}'}[comment.status] : comment.status}</span>
            </div>
            <form action="{{ url('admin/exam-comments') }}/${commentId}/respond" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ get_phrase('Admin valasz') }}:</label>
                    <textarea name="admin_response" class="form-control" rows="3" placeholder="{{ get_phrase('Irj valaszt a felhasznalonak...') }}">${comment.admin_response || ''}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ get_phrase('Statusz') }}:</label>
                    <select name="status" class="form-control">
                        <option value="pending" ${comment.status === 'pending' ? 'selected' : ''}>{{ get_phrase('Feldolgozasra var') }}</option>
                        <option value="reviewed" ${comment.status === 'reviewed' ? 'selected' : ''}>{{ get_phrase('Atnezte') }}</option>
                        <option value="resolved" ${comment.status === 'resolved' ? 'selected' : ''}>{{ get_phrase('Megoldva') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">{{ get_phrase('Mentes') }}</button>
            </form>
        `;

        new bootstrap.Modal(document.getElementById('commentDetailModal')).show();
    }

    function updateStatus(commentId, status) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ url("admin/exam-comments") }}/' + commentId + '/respond';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);

        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);

        document.body.appendChild(form);
        form.submit();
    }

    function confirmDelete(commentId) {
        Swal.fire({
            title: '{{ get_phrase("Biztosan torli?") }}',
            text: '{{ get_phrase("Ez a muvelet nem vonhato vissza.") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ get_phrase("Igen, torles") }}',
            cancelButtonText: '{{ get_phrase("Megse") }}'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("admin/exam-comments") }}/' + commentId;

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                form.appendChild(method);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush
