<?php

namespace App\Http\Middleware;

use App\Models\Course;
use App\Services\ContentAccessService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * CourseAccessMiddleware - Enforces course access control (FIZ-06)
 *
 * This middleware checks if a user has access to a course before allowing
 * them to view course content (player, lessons, etc.).
 *
 * Access is granted if:
 * - User is admin
 * - User is course instructor
 * - Course is free
 * - User has valid (non-expired) enrollment
 *
 * If access is denied, user is redirected with appropriate message.
 */
class CourseAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get course slug from route parameter
        $courseSlug = $request->route('slug');

        if (!$courseSlug) {
            abort(404);
        }

        // Find the course
        $course = Course::where('slug', $courseSlug)->first();

        if (!$course) {
            abort(404);
        }

        // Check if user is authenticated
        if (!auth()->check()) {
            Session::flash('error', get_phrase('Be kell jelentkeznie a kurzus megtekintesehez'));
            return redirect()->route('login');
        }

        // Use ContentAccessService to check access
        $accessService = app(ContentAccessService::class);
        $access = $accessService->canAccessCourse(auth()->id(), $course->id);

        if (!$access['allowed']) {
            // Handle different access denial scenarios
            switch ($access['status']) {
                case 'locked':
                    Session::flash('error', get_phrase('Elobb be kell iratkoznia erre a kurzusra'));
                    return redirect()->route('course.details', ['slug' => $courseSlug]);

                case 'expired':
                    Session::flash('error', get_phrase('A kurzus elerese lejart. Kerem ujitsa meg a beiratkozasat.'));
                    return redirect()->route('course.details', ['slug' => $courseSlug]);

                case 'not_found':
                    abort(404);

                default:
                    // Generic access denied
                    abort(403, $access['reason'] ?? 'Hozzaferes megtagadva');
            }
        }

        // Access granted - store access info in request for controller use
        $request->attributes->set('course_access', $access);
        $request->attributes->set('course', $course);

        return $next($request);
    }
}
