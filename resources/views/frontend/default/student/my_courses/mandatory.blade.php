@extends('layouts.default')
@push('title', get_phrase('Kotelezo tananyagok'))
@push('meta')@endpush
@push('css')@endpush
@section('content')
    <section class="my-course-content">
        <div class="profile-banner-area"></div>
        <div class="container profile-banner-area-container">
            <div class="row">
                @include('frontend.default.student.left_sidebar')

                <div class="col-lg-9 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <h4 class="g-title mb-0">{{ get_phrase('Kotelezo tananyagok') }}</h4>
                        @if ($incomplete_count > 0)
                            <span class="badge bg-danger fs-6">{{ $incomplete_count }} {{ get_phrase('nem teljesitett') }}</span>
                        @endif
                    </div>

                    <div class="row mt-4">
                        @forelse ($mandatory_courses as $item)
                            @php
                                $course = $item['course'];
                                $requirement = $item['requirement'];
                                $isCompleted = $item['is_completed'];
                                $deadline = $item['deadline'];
                                $course_progress = progress_bar($course->id);
                            @endphp
                            <div class="col-lg-4 col-md-4 col-sm-6 mb-30">
                                <div class="card Ecard g-card c-card">
                                    <div class="card-head position-relative">
                                        <img src="{{ get_image($course->thumbnail) }}" alt="course-thumbnail">
                                        <!-- Completion badge overlay -->
                                        @if ($isCompleted)
                                            <span class="position-absolute top-0 end-0 m-2 badge bg-success">
                                                <i class="fi-rr-check me-1"></i>{{ get_phrase('Teljesitve') }}
                                            </span>
                                        @else
                                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger">
                                                {{ get_phrase('Nem teljesitett') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="card-body entry-details">
                                        <div class="info-card mb-15">
                                            <div class="creator">
                                                <img src="{{ get_image($course->creator->photo ?? '') }}" alt="author-image">
                                                <h5>{{ $course->creator->name ?? '-' }}</h5>
                                            </div>
                                        </div>
                                        <div class="entry-title">
                                            <a href="{{ route('course.details', $course->slug) }}">
                                                <h3 class="w-100 ellipsis-line-2">{{ ucfirst($course->title) }}</h3>
                                            </a>
                                        </div>

                                        <!-- Credit points display -->
                                        @if ($course->credit_points > 0)
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="fi-rr-star text-warning"></i>
                                                <span class="text-muted">{{ $course->credit_points }} {{ get_phrase('kredit pont') }}</span>
                                            </div>
                                        @endif

                                        <div class="single-progress">
                                            <div class="d-flex justify-content-between align-items-center mb-10">
                                                <h5>{{ get_phrase('Haladas') }}</h5>
                                                <p>{{ $course_progress }}%</p>
                                            </div>
                                            <div class="progress" role="progressbar" aria-valuenow="{{ $course_progress }}" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-bar {{ $isCompleted ? 'bg-success' : '' }}" style="width: {{ $course_progress }}%"></div>
                                            </div>
                                        </div>

                                        <!-- Deadline display -->
                                        @if ($deadline)
                                            @php
                                                $isOverdue = $deadline->isPast();
                                                $isUrgent = !$isOverdue && $deadline->diffInDays(now()) <= 7;
                                            @endphp
                                            <div class="class-details pt-3">
                                                <div class="d-flex gap-3 justify-content-between align-items-center">
                                                    <span class="text-capitalize">{{ get_phrase('Hatarido') }}:</span>
                                                    <span class="badge {{ $isOverdue ? 'bg-danger' : ($isUrgent ? 'bg-warning' : 'bg-info') }}">
                                                        {{ $deadline->format('Y. m. d.') }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif

                                        @php
                                            $watch_history = App\Models\Watch_history::where('course_id', $course->id)
                                                ->where('student_id', auth()->user()->id)
                                                ->first();

                                            $lesson = App\Models\Lesson::where('course_id', $course->id)
                                                ->orderBy('sort', 'asc')
                                                ->first();

                                            if (!$watch_history && !$lesson) {
                                                $url = route('course.player', ['slug' => $course->slug]);
                                            } else {
                                                if ($watch_history) {
                                                    $lesson_id = $watch_history->watching_lesson_id;
                                                } elseif ($lesson) {
                                                    $lesson_id = $lesson->id;
                                                }
                                                $url = route('course.player', ['slug' => $course->slug, 'id' => $lesson_id]);
                                            }
                                        @endphp

                                        @if ($isCompleted)
                                            <a href="{{ $url }}" class="eBtn learn-btn w-100 text-center mt-20 f-500 bg-success">
                                                <i class="fi-rr-check me-1"></i>{{ get_phrase('Ujra megnezem') }}
                                            </a>
                                        @elseif ($course_progress > 0)
                                            <a href="{{ $url }}" class="eBtn learn-btn w-100 text-center mt-20 f-500">
                                                {{ get_phrase('Folytatas') }}
                                            </a>
                                        @else
                                            <a href="{{ $url }}" class="eBtn learn-btn w-100 text-center mt-20 f-500">
                                                {{ get_phrase('Inditom') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="row bg-white radius-10 p-4">
                                    <div class="col-12 text-center">
                                        <i class="fi-rr-check-circle text-success" style="font-size: 48px;"></i>
                                        <h5 class="mt-3">{{ get_phrase('Jelenleg nincsenek kotelezo tananyagok.') }}</h5>
                                        <p class="text-muted">{{ get_phrase('Minden kotelezo kurzust teljesitett, vagy nincs aktiv kovetelmeny az On csoportjanak.') }}</p>
                                        <a href="{{ route('my.courses') }}" class="eBtn gradient mt-3">{{ get_phrase('Vissza a kurzusaimhoz') }}</a>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('js')
@endpush
