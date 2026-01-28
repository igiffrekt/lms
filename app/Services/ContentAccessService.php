<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\CartItem;
use App\Models\Watch_history;
use Illuminate\Support\Collection;

/**
 * ContentAccessService - Centralized content access logic (FIZ-06)
 *
 * This service determines whether a user can access a course and provides
 * visual status indicators for UI display.
 *
 * Status values:
 * - 'enrolled': User has an active enrollment
 * - 'free': Course is free and accessible to all
 * - 'admin': User is admin with full access
 * - 'instructor': User is the course instructor
 * - 'external_paid': Placeholder for future per-lecture payment (FIZ-05)
 * - 'locked': User must purchase to access
 * - 'expired': User's enrollment has expired
 */
class ContentAccessService
{
    /**
     * Check if a user can access a course.
     *
     * @param int|null $userId
     * @param int $courseId
     * @return array ['allowed' => bool, 'reason' => string, 'status' => string]
     */
    public function canAccessCourse(?int $userId, int $courseId): array
    {
        $course = Course::find($courseId);

        if (!$course) {
            return [
                'allowed' => false,
                'reason' => 'A kurzus nem talalhato',
                'status' => 'not_found',
            ];
        }

        // Check 1: Admin users always have access
        if ($userId) {
            $user = User::find($userId);
            if ($user && $user->role === 'admin') {
                return [
                    'allowed' => true,
                    'reason' => 'Adminisztratori hozzaferes',
                    'status' => 'admin',
                ];
            }
        }

        // Check 2: Course instructor always has access
        if ($userId && $course->user_id === $userId) {
            return [
                'allowed' => true,
                'reason' => 'Ön a kurzus oktatoja',
                'status' => 'instructor',
            ];
        }

        // Check 3: Free courses (is_free_course = 1 or is_paid = 0) are accessible
        if ($course->is_free_course == 1 || $course->is_paid == 0) {
            return [
                'allowed' => true,
                'reason' => 'Ingyenes kurzus',
                'status' => 'free',
            ];
        }

        // Check 4: Enrollment record exists and not expired
        if ($userId) {
            $enrollment = Enrollment::where('course_id', $courseId)
                ->where('user_id', $userId)
                ->orderBy('id', 'desc')
                ->first();

            if ($enrollment) {
                // Check if enrollment is expired
                if ($enrollment->expiry_date !== null && $enrollment->expiry_date > 0 && $enrollment->expiry_date < time()) {
                    return [
                        'allowed' => false,
                        'reason' => 'A kurzus elerese lejart',
                        'status' => 'expired',
                    ];
                }

                return [
                    'allowed' => true,
                    'reason' => 'Aktiv beiratkozas',
                    'status' => 'enrolled',
                ];
            }

            // Check 5: External professional - placeholder for FIZ-05
            // Future: Check if user belongs to external professional group
            // and if per-lecture payment is enabled
            // For now, return locked
        }

        // Default: Locked - user must purchase
        return [
            'allowed' => false,
            'reason' => 'Beiratkozas szukseges',
            'status' => 'locked',
        ];
    }

    /**
     * Get simplified access status for visual indicators.
     *
     * @param int|null $userId
     * @param int $courseId
     * @return string Status: 'enrolled', 'free', 'admin', 'instructor', 'locked', 'expired'
     */
    public function getAccessStatus(?int $userId, int $courseId): string
    {
        return $this->canAccessCourse($userId, $courseId)['status'];
    }

    /**
     * Get all courses the user can access with completion info.
     *
     * @param int $userId
     * @return Collection
     */
    public function getUserAccessibleCourses(int $userId): Collection
    {
        $user = User::find($userId);
        if (!$user) {
            return collect([]);
        }

        // Get enrolled courses
        $enrolledCourseIds = Enrollment::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', 0)
                    ->orWhere('expiry_date', '>=', time());
            })
            ->pluck('course_id')
            ->unique();

        // Get free courses
        $freeCourses = Course::where('status', 'active')
            ->where(function ($query) {
                $query->where('is_free_course', 1)
                    ->orWhere('is_paid', 0);
            })
            ->pluck('id');

        // If admin, get all active courses
        if ($user->role === 'admin') {
            $courseIds = Course::where('status', 'active')->pluck('id');
        } else {
            $courseIds = $enrolledCourseIds->merge($freeCourses)->unique();
        }

        return Course::whereIn('id', $courseIds)
            ->with('creator')
            ->get()
            ->map(function ($course) use ($userId, $enrolledCourseIds) {
                $status = $this->getAccessStatus($userId, $course->id);
                $progress = $this->getCourseProgress($userId, $course->id);

                return [
                    'course' => $course,
                    'status' => $status,
                    'is_enrolled' => $enrolledCourseIds->contains($course->id),
                    'progress' => $progress,
                    'is_completed' => $progress >= 100,
                ];
            });
    }

    /**
     * Get courses in wishlist or cart that are not enrolled (locked).
     *
     * @param int $userId
     * @return Collection
     */
    public function getLockedCourses(int $userId): Collection
    {
        // Get enrolled course IDs
        $enrolledCourseIds = Enrollment::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', 0)
                    ->orWhere('expiry_date', '>=', time());
            })
            ->pluck('course_id');

        // Get wishlist course IDs
        $wishlistCourseIds = Wishlist::where('user_id', $userId)
            ->pluck('course_id');

        // Get cart course IDs
        $cartCourseIds = CartItem::where('user_id', $userId)
            ->pluck('course_id');

        // Combine wishlist and cart, exclude enrolled
        $lockedCourseIds = $wishlistCourseIds->merge($cartCourseIds)
            ->unique()
            ->diff($enrolledCourseIds);

        return Course::whereIn('id', $lockedCourseIds)
            ->where('status', 'active')
            ->with('creator')
            ->get()
            ->map(function ($course) use ($userId) {
                return [
                    'course' => $course,
                    'status' => 'locked',
                    'in_wishlist' => Wishlist::where('user_id', $userId)
                        ->where('course_id', $course->id)
                        ->exists(),
                    'in_cart' => CartItem::where('user_id', $userId)
                        ->where('course_id', $course->id)
                        ->exists(),
                ];
            });
    }

    /**
     * Get course progress percentage for a user.
     *
     * @param int $userId
     * @param int $courseId
     * @return float
     */
    public function getCourseProgress(int $userId, int $courseId): float
    {
        // Use the existing progress_bar helper function if available
        if (function_exists('progress_bar')) {
            return (float) progress_bar($courseId, $userId);
        }

        // Fallback: Calculate manually
        $watchHistory = Watch_history::where('student_id', $userId)
            ->where('course_id', $courseId)
            ->first();

        if (!$watchHistory) {
            return 0.0;
        }

        $completedLessons = json_decode($watchHistory->completed_lesson, true) ?? [];
        $totalLessons = \App\Models\Lesson::where('course_id', $courseId)->count();

        if ($totalLessons === 0) {
            return 0.0;
        }

        return round((count($completedLessons) / $totalLessons) * 100, 2);
    }

    /**
     * Get enrollment details for a user and course.
     *
     * @param int $userId
     * @param int $courseId
     * @return array|null
     */
    public function getEnrollmentDetails(int $userId, int $courseId): ?array
    {
        $enrollment = Enrollment::where('course_id', $courseId)
            ->where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->first();

        if (!$enrollment) {
            return null;
        }

        $isExpired = $enrollment->expiry_date !== null
            && $enrollment->expiry_date > 0
            && $enrollment->expiry_date < time();

        return [
            'enrollment' => $enrollment,
            'entry_date' => $enrollment->entry_date,
            'expiry_date' => $enrollment->expiry_date,
            'is_expired' => $isExpired,
            'is_lifetime' => $enrollment->expiry_date === null || $enrollment->expiry_date == 0,
        ];
    }
}
