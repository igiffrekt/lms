<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\CourseRequirement;
use App\Models\Enrollment;
use App\Models\Watch_history;

class MyCoursesController extends Controller
{
    public function index()
    {
        $page_data['my_courses'] = Enrollment::join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->where('enrollments.user_id', auth()->user()->id)
            ->whereRaw('enrollments.id = (SELECT MAX(e.id) FROM enrollments e WHERE e.user_id = enrollments.user_id AND e.course_id = enrollments.course_id)')
            ->select('enrollments.*', 'courses.slug', 'courses.title', 'courses.thumbnail', 'users.name as user_name', 'users.photo as user_photo')
            ->paginate(6);

        $view_path = 'frontend.' . get_frontend_settings('theme') . '.student.my_courses.index';
        return view($view_path, $page_data);
    }

    /**
     * Display mandatory courses for the current user's group.
     *
     * Fetches active mandatory course requirements for the user's group,
     * checks completion status using Watch_history.completed_date field,
     * and displays them with deadline information.
     */
    public function mandatory()
    {
        $user = auth()->user();
        $userGroupId = $user->user_group_id;

        // Get active mandatory requirements for user's group (including null = all groups)
        $requirements = CourseRequirement::active()
            ->mandatory()
            ->forUserGroup($userGroupId)
            ->with(['course', 'course.creator'])
            ->get();

        // Build course list with completion status
        $mandatoryCourses = [];
        foreach ($requirements as $requirement) {
            $course = $requirement->course;
            if (!$course || $course->status !== 'active') {
                continue;
            }

            // Check completion status using Watch_history.completed_date
            // This matches existing codebase pattern for course completion detection
            $isCompleted = Watch_history::where('student_id', $user->id)
                ->where('course_id', $course->id)
                ->whereNotNull('completed_date')
                ->exists();

            $mandatoryCourses[] = [
                'course' => $course,
                'requirement' => $requirement,
                'is_completed' => $isCompleted,
                'deadline' => $requirement->ends_at,
            ];
        }

        $page_data['mandatory_courses'] = $mandatoryCourses;
        $page_data['incomplete_count'] = collect($mandatoryCourses)->where('is_completed', false)->count();

        $view_path = 'frontend.' . get_frontend_settings('theme') . '.student.my_courses.mandatory';
        return view($view_path, $page_data);
    }
}
