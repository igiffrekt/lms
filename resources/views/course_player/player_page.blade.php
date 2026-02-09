@if (isset($lesson_details->lesson_type))
    @php
        // Check if this lesson is completed
        $lesson_history = App\Models\Watch_history::where('course_id', $course_details->id)
            ->where('student_id', auth()->user()->id)
            ->first();
        $completed_lesson_arr = $lesson_history ? json_decode($lesson_history->completed_lesson, true) : [];
        $completed_lesson_arr = is_array($completed_lesson_arr) ? $completed_lesson_arr : [];
        $is_lesson_completed = in_array($lesson_details->id, $completed_lesson_arr);

        // Get next lesson for navigation
        $current_section = App\Models\Lesson::where('id', $lesson_details->id)->value('section_id');
        $next_lesson = App\Models\Lesson::where('section_id', $current_section)
            ->where('sort', '>', $lesson_details->sort ?? 0)
            ->orderBy('sort')
            ->first();

        // If no next lesson in current section, check next sections
        if (!$next_lesson) {
            $current_section_sort = App\Models\Section::where('id', $current_section)->value('sort');
            $next_sections = App\Models\Section::where('course_id', $course_details->id)
                ->where('sort', '>', $current_section_sort ?? 0)
                ->orderBy('sort')
                ->get();

            foreach ($next_sections as $section) {
                $next_lesson = App\Models\Lesson::where('section_id', $section->id)
                    ->orderBy('sort')
                    ->first();
                if ($next_lesson) break;
            }
        }
    @endphp

    @if ($lesson_details->lesson_type == 'text')
        @php
            // Show attachment content, or fallback to summary if attachment is empty
            $text_content = !empty($lesson_details->attachment) ? $lesson_details->attachment : $lesson_details->summary;
        @endphp
        <div class="course-video-area border-primary">
            <div class="text_show">
                {!! removeScripts($text_content) !!}
            </div>

            {{-- Mark as Complete Button for Text Lessons --}}
            <div class="lesson-complete-btn">
                @if ($is_lesson_completed)
                    @if ($next_lesson)
                        <a href="{{ route('course.player', ['slug' => $course_details->slug, 'id' => $next_lesson->id]) }}" class="btn-complete" style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">
                            <span>{{ get_phrase('Következő lecke') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <button type="button" class="btn-complete completed" disabled>
                            <i class="fas fa-check-circle"></i>
                            <span>{{ get_phrase('Tanfolyam befejezve') }}</span>
                        </button>
                    @endif
                @else
                    <button type="button" class="btn-complete" id="lesson-complete-btn"
                            data-lesson-id="{{ $lesson_details->id }}"
                            data-completed="false"
                            data-next-lesson-url="{{ $next_lesson ? route('course.player', ['slug' => $course_details->slug, 'id' => $next_lesson->id]) : '' }}">
                        <i class="fas fa-check"></i>
                        <span>{{ get_phrase('Lecke befejezése') }}</span>
                    </button>
                @endif
            </div>
        </div>
    @elseif ($lesson_details->lesson_type == 'video-url')
        <div class="course-video-area border-primary border">
            <!-- Video -->
            <div class="course-video-wrap">
                <div id="player">
                    <iframe src="{{ $lesson_details->lesson_src }}?origin=https://plyr.io&amp;iv_load_policy=3&amp;modestbranding=1&amp;playsinline=1&amp;showinfo=0&amp;rel=0&amp;enablejsapi=1" allowfullscreen allowtransparency allow="autoplay"></iframe>
                </div>
                @include('course_player.player_config')
            </div>
        </div>
    @elseif ($lesson_details->lesson_type == 'scorm')
        <div class="course-video-area">
            <div class="course-video-wrap">
                <div>
                    @if ($lesson_details->attachment_type == 'iSpring')
                        <iframe class="embed-responsive-item"
                            src="{{ asset('uploads/lesson_file/scorm_content/' . $lesson_details->attachment . '/res/index.html') }}"
                            allowfullscreen allowtransparency width="100%" height="100%" allow="autoplay"></iframe>
                    @elseif ($lesson_details->attachment_type == 'articulate')
                        <iframe class="embed-responsive-item"
                            src="{{ asset('uploads/lesson_file/scorm_content/' . $lesson_details->attachment . '/index.html') }}"
                            allowfullscreen allowtransparency width="100%" height="100%" allow="autoplay"></iframe>
                    @elseif ($lesson_details->attachment_type == 'adobeCaptivate')
                        <iframe class="embed-responsive-item"
                            src="{{ asset('uploads/lesson_file/scorm_content/' . $lesson_details->attachment . '/index.html') }}"
                            allowfullscreen allowtransparency width="100%" height="100%" allow="autoplay"></iframe>
                    @endif

                </div>
            </div>
        </div>
    @elseif($lesson_details->lesson_type == 'system-video')
        @php
            $watermark_type = get_player_settings('watermark_type');
            $lesson_video = $lesson_details->lesson_src;
            if ($watermark_type == 'ffmpeg') {
                $origin = dirname($lesson_details->lesson_src);
                $dir = $origin . '/watermark';
                $file = str_replace($origin, '', $lesson_details->lesson_src);
                $lesson_video = "{$dir}{$file}";
            }
        @endphp
        <div class="course-video-area border-primary border">
            <!-- Video -->
            <div class="course-video-wrap">
                <div class=" bd-r-10 mb-16 position-relative bg-light custom-system-video">
                    <video id="player" playsinline controls oncontextmenu="return false;">
                        {{-- <source src="{{ asset($lesson_details->lesson_src) }}" type="video/mp4"> --}}
                        <source src="{{ route('course.get_file', ['course_id' => $lesson_details->course_id, 'lesson_id' => $lesson_details->id]) }}" type="video/mp4">
                    </video>
                    @include('course_player.player_config')
                </div>
            </div>
        </div>
    @elseif($lesson_details->lesson_type == 'image')
        @php
            // $img = asset('uploads/lesson_file/attachment/' . $lesson_details->attachment);
            $img = route('course.get_file', ['course_id' => $lesson_details->course_id, 'lesson_id' => $lesson_details->id])
        @endphp
        <div class="course-video-area border-primary">
            <div class="p-3">
                <img width="100%" class="max-w-auto" height="auto" src="{{ $img }}" />
            </div>

            {{-- Mark as Complete Button for Image Lessons --}}
            <div class="lesson-complete-btn">
                @if ($is_lesson_completed)
                    @if ($next_lesson)
                        <a href="{{ route('course.player', ['slug' => $course_details->slug, 'id' => $next_lesson->id]) }}" class="btn-complete" style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">
                            <span>{{ get_phrase('Következő lecke') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <button type="button" class="btn-complete completed" disabled>
                            <i class="fas fa-check-circle"></i>
                            <span>{{ get_phrase('Tanfolyam befejezve') }}</span>
                        </button>
                    @endif
                @else
                    <button type="button" class="btn-complete" id="lesson-complete-btn"
                            data-lesson-id="{{ $lesson_details->id }}"
                            data-completed="false"
                            data-next-lesson-url="{{ $next_lesson ? route('course.player', ['slug' => $course_details->slug, 'id' => $next_lesson->id]) : '' }}">
                        <i class="fas fa-check"></i>
                        <span>{{ get_phrase('Lecke befejezése') }}</span>
                    </button>
                @endif
            </div>
        </div>
    {{--
        Vimeo Video Player Integration (TAN-01 - Video Domain Restriction)

        IMPORTANT: For video protection to work, each Vimeo video must have domain
        restriction configured in Vimeo's privacy settings. This prevents embedding
        on unauthorized websites.

        Configuration steps:
        1. Admin configures allowed domains at /admin/vimeo-settings
        2. Each video must be manually configured in Vimeo:
           - Go to video Settings > Privacy
           - Set "Where can this video be embedded?" to "Specific domains"
           - Add the domains from the admin settings

        Security parameters used:
        - dnt=1: Do Not Track - prevents analytics tracking
        - transparent=0: Solid background for consistent appearance
        - referrerpolicy: Strict origin for security

        Error handling: If domain restriction blocks playback, Vimeo shows its own
        error message. JavaScript error handler provides additional user feedback.
    --}}
    @elseif($lesson_details->lesson_type == 'vimeo-url' && $lesson_details->video_type == 'vimeo')
        @php
            $video_url = $lesson_details->lesson_src;
            // Extract video ID and optional hash for private videos
            $video_id = '';
            $video_hash = '';

            // Match vimeo.com/ID or vimeo.com/ID/HASH patterns
            if (preg_match('/vimeo\.com\/(\d+)(\/([a-zA-Z0-9]+))?/', $video_url, $matches)) {
                $video_id = $matches[1];
                $video_hash = isset($matches[3]) ? $matches[3] : '';
            } else {
                // Fallback to old method
                $video_id = str_replace('https://vimeo.com/', '', $video_url);
            }

            // Build player URL with security parameters
            $player_url = "https://player.vimeo.com/video/{$video_id}";
            $params = [
                'dnt' => '1',           // Do Not Track
                'loop' => 'false',
                'byline' => 'false',    // Hide uploader name
                'portrait' => 'false',  // Hide uploader avatar
                'title' => 'false',     // Hide video title
                'speed' => 'true',      // Allow playback speed control
                'transparent' => '0',   // Solid background
                'gesture' => 'media'
            ];

            // Add hash parameter for private videos
            if (!empty($video_hash)) {
                $params['h'] = $video_hash;
            }

            $player_url .= '?' . http_build_query($params);
        @endphp

        <div class="course-video-area border-primary border">
            <!-- Vimeo Video Player -->
            <div class="course-video-wrap">
                <div id="player">
                    <!-- Vimeo iframe with security parameters and referrer policy -->
                    <iframe
                        id="vimeo-player"
                        height="500"
                        src="{{ $player_url }}"
                        allowfullscreen
                        allowtransparency
                        allow="autoplay"
                        referrerpolicy="strict-origin-when-cross-origin"
                        onload="vimeoPlayerLoaded()"
                        onerror="vimeoPlayerError()"
                    ></iframe>
                    @include('course_player.player_config')
                </div>

                <!-- Error message container (hidden by default) -->
                <div id="vimeo-error-message" class="alert alert-warning d-none text-center mt-3">
                    <i class="fi-rr-exclamation-triangle me-2"></i>
                    <strong>{{ get_phrase('Video betoltes sikertelen') }}</strong>
                    <p class="mb-0 mt-2">
                        {{ get_phrase('A video nem elerheto vagy a domain korlatozas miatt nem jatszodik le') }}.
                        {{ get_phrase('Kerje meg az adminisztratort a beallitasok ellenorzesere') }}.
                    </p>
                </div>
            </div>
        </div>

        <script>
            "use strict";

            var vimeoLoadTimeout = null;

            /**
             * Called when Vimeo iframe loads successfully
             */
            function vimeoPlayerLoaded() {
                // Clear any pending timeout
                if (vimeoLoadTimeout) {
                    clearTimeout(vimeoLoadTimeout);
                }
            }

            /**
             * Called when Vimeo iframe fails to load
             * Shows user-friendly error message
             */
            function vimeoPlayerError() {
                document.getElementById('vimeo-error-message').classList.remove('d-none');
                document.getElementById('vimeo-player').style.display = 'none';
            }

            // Set a timeout to detect if iframe fails to load properly
            // Vimeo domain restriction errors may not trigger onerror
            document.addEventListener('DOMContentLoaded', function() {
                vimeoLoadTimeout = setTimeout(function() {
                    var iframe = document.getElementById('vimeo-player');
                    if (iframe) {
                        // Check if iframe content is accessible (same-origin policy will block this for external content)
                        // This is a fallback - actual domain restriction errors are handled by Vimeo's player
                        try {
                            // If we can access contentWindow, the iframe loaded
                            if (iframe.contentWindow && iframe.contentWindow.location) {
                                // Successfully loaded
                            }
                        } catch (e) {
                            // Cross-origin - this is expected for Vimeo content
                        }
                    }
                }, 5000);
            });
        </script>
    @elseif($lesson_details->lesson_type == 'google_drive')
        @php
            $video_url = $lesson_details->lesson_src;
            $url_array_1 = explode('/', $video_url . '/');
            $url_array_2 = explode('=', $video_url);
            $video_id = null;
            if ($url_array_1[4] == 'd'):
                $video_id = $url_array_1[5];
            else:
                $video_id = $url_array_2[1];
            endif;
        @endphp
        <div class="course-video-area border-primary border">
            <!-- Video -->
            <div class="course-video-wrap">
                <video width="100%" height="680" id="player" playsinline controls>
                    <source class="" src="https://www.googleapis.com/drive/v3/files/{{ $video_id }}?alt=media&key={{ get_settings('youtube_api_key') }}" type="video/mp4">
                </video>
                @include('course_player.player_config')
            </div>
        </div>
    @elseif($lesson_details->lesson_type == 'html5')
        <div class="course-video-area border-primary border">
            <!-- Video -->
            <div class="course-video-wrap">
                <video width="100%" height="680" id="player" playsinline controls>
                    <source class="remove_video_src" src="{{ $lesson_details->lesson_src }}" type="video/mp4">
                </video>
                @include('course_player.player_config')
            </div>
        </div>
    @elseif($lesson_details->lesson_type == 'document_type')
            @php
                $src = route('course.get_file', ['course_id' => $lesson_details->course_id, 'lesson_id' => $lesson_details->id])
            @endphp
        @if ($lesson_details->attachment_type == 'pdf')
            {{-- <iframe class="embed-responsive-item" width="100%" src="{{ $src }}" allowfullscreen></iframe> --}}

            <iframe class="embed-responsive-item" width="100%" height="600px" src="{{ route('pdf_canvas', ['course_id' => $lesson_details->course_id, 'lesson_id' => $lesson_details->id]) }}" allowfullscreen></iframe>




        @elseif($lesson_details->attachment_type == 'doc' || $lesson_details->attachment_type == 'ppt')
            <iframe class="embed-responsive-item" width='100%' src="https://view.officeapps.live.com/op/embed.aspx?src={{ $src }}" frameborder='0'></iframe>
        @elseif($lesson_details->attachment_type == 'txt')
            <iframe class="embed-responsive-item" width='100%' src="{{ $src }}" frameborder='0'></iframe>
        @endif
    @elseif($lesson_details->lesson_type == 'quiz')
        <div class="course-video-area border-primary pb-5">
            @include('course_player.quiz.index')
        </div>
    @else
        <iframe class="embed-responsive-item" width="100%" src="{{ $lesson_details->lesson_src }}" allowfullscreen></iframe>
    @endif
@endif

<script>
    // Disable right-click on video
    document.getElementById('player').oncontextmenu = function() {
        return false; // Prevent right-click menu
    };
</script>