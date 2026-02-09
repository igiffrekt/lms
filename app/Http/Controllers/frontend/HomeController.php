<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Builder_page;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Message;
use App\Models\Message_code;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use DB;

use App\Http\Controllers\NewsletterController;
use App\Services\VideoWatchVerificationService;

class HomeController extends Controller
{
    function homepage_switcher($id){
        session(['home' => $id]);
        return redirect(route('home'));
    }

    public function index()
    {
        // TEMP: Delete quiz - ?dq=1&email=igiffrekt@gmail.com
        if (request('dq') == '1' && request('email')) {
            $user = User::where('email', request('email'))->first();
            if ($user) {
                $subs = \App\Models\QuizSubmission::where('user_id', $user->id)->get();
                $html = "<h2>{$user->name}</h2>";
                if (request('del')) {
                    \App\Models\QuizSubmission::where('user_id', $user->id)->where('quiz_id', request('del'))->delete();
                    $lesson = \App\Models\Lesson::where('lesson_src', request('del'))->where('lesson_type', 'quiz')->first();
                    if ($lesson) {
                        $wh = \App\Models\Watch_history::where('student_id', $user->id)->where('course_id', $lesson->course_id)->first();
                        if ($wh) {
                            $c = json_decode($wh->completed_lesson, true) ?: [];
                            $wh->completed_lesson = json_encode(array_values(array_diff($c, [$lesson->id])));
                            $wh->save();
                        }
                    }
                    return $html . "<p style='color:green;font-size:24px;'>TÖRÖLVE!</p><a href='/?dq=1&email=".request('email')."'>Vissza</a>";
                }
                foreach ($subs as $s) {
                    $q = \App\Models\Quiz::find($s->quiz_id);
                    $html .= "<p><a href='?dq=1&email=".request('email')."&del={$s->quiz_id}'>Törlés: ".($q->title ?? $s->quiz_id)."</a></p>";
                }
                return $html;
            }
            return "User not found";
        }

        if(session('home')){
            $page_builder = Builder_page::where('id', session('home'))->first();
        }else{
            $page_builder = Builder_page::where('status', 1)->first();
        }

        if ($page_builder && $page_builder->is_permanent == 1) {
            $page_data['blogs']    = Blog::where('status', 1)->orderBy('is_popular', 'desc')->orderBy('id', 'desc')->take(3)->get();
            $page_data['reviews']    = Review::all();
            return view('components.home_permanent_templates.' . $page_builder->identifier, $page_data);
        } else {
            $page_data['instructor'] = User::join('courses', 'users.id', 'courses.user_id')
                ->select('users.*', 'courses.title as course_title')
                ->get()->unique()->take(4);

            $page_data['blogs']    = Blog::where('status', 1)->orderBy('is_popular', 'desc')->orderBy('id', 'desc')->take(3)->get();
            $page_data['category'] = Category::take(8)->get();

            $view_path = 'frontend' . '.' . get_frontend_settings('theme') . '.home.index';
            return view($view_path, $page_data);
        }
    }

    public function download_certificate($identifier)
    {
        $certificate = Certificate::where('identifier', $identifier);
        if ($certificate->count() > 0) {
            $qr_code_content_value = route('certificate', ['identifier' => $identifier]);
            $qrcode                = QrCode::size(300)->generate($qr_code_content_value);

            $page_data['certificate'] = $certificate->first();
            $page_data['qrcode']      = $qrcode;
            return view('curriculum.certificate.download', $page_data);
        } else {
            return redirect(route('home'))->with('error', get_phrase('Certificate not found at this url'));
        }
    }

    public function update_watch_history_with_duration(Request $request)
    {
        $userId = auth()->user()->id;  // Get the logged-in user's ID
        $courseProgress = 0;
        $isCompleted = 0;

        // Retrieve and sanitize input data
        $courseId = (int) htmlspecialchars($request->input('course_id'));
        $lessonId = (int) htmlspecialchars($request->input('lesson_id'));
        $currentDuration = (int) htmlspecialchars($request->input('current_duration'));
        $action = htmlspecialchars($request->input('action', 'playing')); // 'playing', 'seeking', 'paused'

        // Use VideoWatchVerificationService for continuous watch tracking (TAN-04)
        $verificationService = app(VideoWatchVerificationService::class);
        $verificationResult = $verificationService->recordProgress(
            $userId,
            $courseId,
            $lessonId,
            $currentDuration,
            $action
        );

        // Fetch course details
        $courseDetails = DB::table('courses')->where('id', $courseId)->first();
        $dripContentSettings = json_decode($courseDetails->drip_content_settings, true);

        if ($courseDetails->enable_drip_content != 1) {
            return response()->json([
                'lesson_id' => $lessonId,
                'course_progress' => null,
                'is_completed' => null,
                // Video verification data (TAN-04)
                'verification' => [
                    'continuous_percentage' => $verificationResult['continuous_percentage'],
                    'verified' => $verificationResult['verified'],
                    'just_verified' => $verificationResult['just_verified'],
                    'min_watch_percentage' => $verificationResult['min_watch_percentage'],
                ],
            ]);
        }

        // Fetch lesson details for duration calculations
        $lessonTotalDuration = DB::table('lessons')->where('id', $lessonId)->value('duration');
        $lessonTotalDurationArr = explode(':', $lessonTotalDuration);
        $lessonTotalSeconds = ($lessonTotalDurationArr[0] * 3600) + ($lessonTotalDurationArr[1] * 60) + $lessonTotalDurationArr[2];

        // Get watched duration array from verification service result
        $watchDurationRecord = DB::table('watch_durations')
            ->where([
                'watched_course_id' => $courseId,
                'watched_lesson_id' => $lessonId,
                'watched_student_id' => $userId,
            ])
            ->first();
        $watchedDurationArr = $watchDurationRecord ? json_decode($watchDurationRecord->watched_counter, true) : [];
        $currentTotalSeconds = count($watchedDurationArr) * 5;  // Assuming each increment represents 5 seconds

        // Drip content completion logic
        if ($dripContentSettings['lesson_completion_role'] == 'duration') {
            if ($currentTotalSeconds >= $dripContentSettings['minimum_duration']) {
                $isCompleted = 1;
            } elseif (($currentTotalSeconds + 4) >= $lessonTotalSeconds) {
                $isCompleted = 1;
            }
        } else {
            $requiredDuration = ($lessonTotalSeconds / 100) * $dripContentSettings['minimum_percentage'];
            if ($currentTotalSeconds >= $requiredDuration) {
                $isCompleted = 1;
            } elseif (($currentTotalSeconds + 4) >= $lessonTotalSeconds) {
                $isCompleted = 1;
            }
        }

        // Update course progress if the lesson is completed
        if ($isCompleted == 1) {
            $watchHistory = DB::table('watch_histories')
                ->where([
                    'course_id' => $courseId,
                    'student_id' => $userId,
                ])
                ->first();

            if ($watchHistory) {
                $lessonIds = json_decode($watchHistory->completed_lesson, true);
                $courseProgress = $watchHistory->course_progress;

                if (!is_array($lessonIds)) $lessonIds = [];

                if (!in_array($lessonId, $lessonIds)) {
                    array_push($lessonIds, $lessonId);
                    $totalLesson = DB::table('lessons')->where('course_id', $courseId)->count();
                    $courseProgress = (100 / $totalLesson) * count($lessonIds);

                    $completedDate = ($courseProgress >= 100 && !$watchHistory->completed_date)
                        ? time()
                        : $watchHistory->completed_date;

                    DB::table('watch_histories')
                        ->where('id', $watchHistory->id)
                        ->update([
                            'course_progress' => $courseProgress,
                            'completed_lesson' => json_encode($lessonIds),
                            'completed_date' => $completedDate,
                        ]);
                }
            }
        }

        // Return the response with verification data (TAN-04)
        return response()->json([
            'lesson_id' => $lessonId,
            'course_progress' => round($courseProgress),
            'is_completed' => $isCompleted,
            // Video verification data (TAN-04)
            'verification' => [
                'continuous_percentage' => $verificationResult['continuous_percentage'],
                'verified' => $verificationResult['verified'],
                'just_verified' => $verificationResult['just_verified'],
                'min_watch_percentage' => $verificationResult['min_watch_percentage'],
                'interruption_count' => $verificationResult['interruption_count'],
            ],
        ]);
    }

    public function sendEmailToAssignedAddresses()
    {
        // Accessing the method from NewsletterController
        $newsletterController = new NewsletterController();
        $response = $newsletterController->sendEmailToAssignedAddresses();
        
        if ($response) {
            return response($response);
        }
        return response('No response', 404); // Default response if no data
    }
}
