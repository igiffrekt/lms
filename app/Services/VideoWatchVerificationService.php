<?php

namespace App\Services;

use App\Models\WatchDuration;
use App\Models\Course;
use App\Models\Lesson;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * VideoWatchVerificationService (TAN-04)
 *
 * Tracks continuous (uninterrupted) video watch percentage and verifies
 * that users actually watch training content rather than skipping through.
 * Credit points are only awarded after 80%+ uninterrupted viewing.
 */
class VideoWatchVerificationService
{
    // Gap threshold in seconds - if position jumps more than this, it's an interruption
    private const GAP_THRESHOLD_SECONDS = 15;

    // Pause threshold in seconds - if paused longer than this, new segment starts
    private const PAUSE_THRESHOLD_SECONDS = 30;

    // Expected update interval in seconds (player sends updates every 5 seconds)
    private const EXPECTED_UPDATE_INTERVAL = 10;

    /**
     * Record video progress and track continuous watching
     *
     * @param int $userId
     * @param int $courseId
     * @param int $lessonId
     * @param int $currentDuration Current position in seconds
     * @param string $action 'playing', 'seeking', 'paused'
     * @return array Progress data including verification status
     */
    public function recordProgress(
        int $userId,
        int $courseId,
        int $lessonId,
        int $currentDuration,
        string $action = 'playing'
    ): array {
        // Get or create watch duration record
        $watchDuration = WatchDuration::firstOrCreate(
            [
                'watched_student_id' => $userId,
                'watched_course_id' => $courseId,
                'watched_lesson_id' => $lessonId,
            ],
            [
                'current_duration' => 0,
                'watched_counter' => json_encode([]),
                'max_continuous_percentage' => 0,
                'last_continuous_start' => null,
                'current_continuous_seconds' => 0,
                'interruption_count' => 0,
                'verified_completion' => false,
                'verified_at' => null,
                'last_position' => null,
                'last_update_at' => null,
            ]
        );

        // Get lesson duration in seconds
        $lesson = Lesson::find($lessonId);
        $lessonDurationSeconds = $this->parseDurationToSeconds($lesson->duration ?? '00:00:00');

        // Get course for min_watch_percentage
        $course = Course::find($courseId);
        $minWatchPercentage = $course->effective_min_watch_percentage;

        // Process based on action type
        $result = match ($action) {
            'seeking' => $this->handleSeeking($watchDuration, $currentDuration),
            'paused' => $this->handlePaused($watchDuration, $currentDuration),
            default => $this->handlePlaying($watchDuration, $currentDuration, $lessonDurationSeconds),
        };

        // Update the stored duration and watched counter (existing behavior)
        $watchedDurationArr = json_decode($watchDuration->watched_counter, true) ?? [];
        if (!in_array($currentDuration, $watchedDurationArr)) {
            $watchedDurationArr[] = $currentDuration;
        }

        $watchDuration->current_duration = $currentDuration;
        $watchDuration->watched_counter = json_encode($watchedDurationArr);
        $watchDuration->last_position = $currentDuration;
        $watchDuration->last_update_at = Carbon::now();

        // Check for verification threshold
        $shouldAwardCredit = false;
        $justVerified = false;

        if (!$watchDuration->verified_completion && $lessonDurationSeconds > 0) {
            $currentPercentage = $watchDuration->calculateContinuousPercentage($lessonDurationSeconds);

            // Update max if current is higher
            if ($currentPercentage > $watchDuration->max_continuous_percentage) {
                $watchDuration->max_continuous_percentage = $currentPercentage;
            }

            // Check if threshold met
            if ($watchDuration->max_continuous_percentage >= $minWatchPercentage) {
                $watchDuration->verified_completion = true;
                $watchDuration->verified_at = Carbon::now();
                $shouldAwardCredit = true;
                $justVerified = true;
            }
        }

        $watchDuration->save();

        return [
            'lesson_id' => $lessonId,
            'current_position' => $currentDuration,
            'continuous_percentage' => $watchDuration->max_continuous_percentage,
            'current_segment_seconds' => $watchDuration->current_continuous_seconds,
            'interruption_count' => $watchDuration->interruption_count,
            'verified' => $watchDuration->verified_completion,
            'just_verified' => $justVerified,
            'should_award_credit' => $shouldAwardCredit,
            'min_watch_percentage' => $minWatchPercentage,
        ];
    }

    /**
     * Handle continuous playing - extend current segment
     */
    private function handlePlaying(WatchDuration $watchDuration, int $currentDuration, int $lessonDurationSeconds): void
    {
        $lastPosition = $watchDuration->last_position;
        $lastUpdate = $watchDuration->last_update_at;

        // Check if this is a new segment start
        if ($lastPosition === null || $watchDuration->last_continuous_start === null) {
            // Start new segment
            $watchDuration->last_continuous_start = $currentDuration;
            $watchDuration->current_continuous_seconds = 0;
            return;
        }

        // Calculate time since last update
        $secondsSinceLastUpdate = $lastUpdate ? Carbon::now()->diffInSeconds($lastUpdate) : 0;

        // Check for pause gap (user was away too long)
        if ($secondsSinceLastUpdate > self::PAUSE_THRESHOLD_SECONDS) {
            // Long pause - start new segment (not counted as interruption)
            $watchDuration->last_continuous_start = $currentDuration;
            $watchDuration->current_continuous_seconds = 0;
            return;
        }

        // Check for position gap (seeking detection)
        $positionDelta = $currentDuration - $lastPosition;

        if ($positionDelta < 0 || $positionDelta > self::GAP_THRESHOLD_SECONDS) {
            // Seeked backward or forward too much - interruption
            $watchDuration->interruption_count++;
            $watchDuration->last_continuous_start = $currentDuration;
            $watchDuration->current_continuous_seconds = 0;
            return;
        }

        // Normal continuous playback - extend segment
        // Only count if position moved forward within expected range
        if ($positionDelta > 0 && $positionDelta <= self::EXPECTED_UPDATE_INTERVAL) {
            $watchDuration->current_continuous_seconds += $positionDelta;
        }
    }

    /**
     * Handle seeking event - always marks interruption
     */
    private function handleSeeking(WatchDuration $watchDuration, int $currentDuration): void
    {
        $watchDuration->interruption_count++;
        $watchDuration->last_continuous_start = $currentDuration;
        $watchDuration->current_continuous_seconds = 0;
    }

    /**
     * Handle pause event - end segment but don't mark as interruption yet
     */
    private function handlePaused(WatchDuration $watchDuration, int $currentDuration): void
    {
        // Just record the pause - the next playing event will determine
        // if it was a long pause (new segment) or short pause (continue)
        // No interruption counted for pause itself
    }

    /**
     * Check if a lesson has been verified for a user
     */
    public function isLessonVerified(int $userId, int $lessonId): bool
    {
        $watchDuration = WatchDuration::where('watched_student_id', $userId)
            ->where('watched_lesson_id', $lessonId)
            ->first();

        return $watchDuration ? $watchDuration->verified_completion : false;
    }

    /**
     * Get verification status for all lessons in a course
     *
     * @param int $userId
     * @param int $courseId
     * @return array Array of lesson verification statuses
     */
    public function getVerificationStatus(int $userId, int $courseId): array
    {
        $lessons = Lesson::where('course_id', $courseId)->get();
        $watchDurations = WatchDuration::where('watched_student_id', $userId)
            ->where('watched_course_id', $courseId)
            ->get()
            ->keyBy('watched_lesson_id');

        $statuses = [];
        foreach ($lessons as $lesson) {
            $watchDuration = $watchDurations->get($lesson->id);
            $lessonDurationSeconds = $this->parseDurationToSeconds($lesson->duration ?? '00:00:00');

            $statuses[$lesson->id] = [
                'lesson_id' => $lesson->id,
                'lesson_title' => $lesson->title,
                'lesson_type' => $lesson->lesson_type,
                'is_video' => $this->isVideoLesson($lesson->lesson_type),
                'verified' => $watchDuration ? $watchDuration->verified_completion : false,
                'verified_at' => $watchDuration?->verified_at,
                'continuous_percentage' => $watchDuration?->max_continuous_percentage ?? 0,
                'interruption_count' => $watchDuration?->interruption_count ?? 0,
                'lesson_duration_seconds' => $lessonDurationSeconds,
            ];
        }

        return $statuses;
    }

    /**
     * Check if all lessons in a course are verified for credit award
     *
     * @param int $userId
     * @param int $courseId
     * @return bool True if all lessons verified (or auto-verified for non-video)
     */
    public function areAllLessonsVerified(int $userId, int $courseId): bool
    {
        $statuses = $this->getVerificationStatus($userId, $courseId);

        foreach ($statuses as $status) {
            // Video lessons must be explicitly verified
            if ($status['is_video'] && !$status['verified']) {
                return false;
            }
            // Non-video lessons are auto-verified when completed
            // (handled separately in observer)
        }

        return true;
    }

    /**
     * Auto-verify a non-video lesson (text, document, etc.)
     * Called when lesson is marked complete in Watch_history
     */
    public function autoVerifyNonVideoLesson(int $userId, int $courseId, int $lessonId): void
    {
        $lesson = Lesson::find($lessonId);
        if (!$lesson || $this->isVideoLesson($lesson->lesson_type)) {
            return;
        }

        WatchDuration::updateOrCreate(
            [
                'watched_student_id' => $userId,
                'watched_course_id' => $courseId,
                'watched_lesson_id' => $lessonId,
            ],
            [
                'current_duration' => 0,
                'watched_counter' => json_encode([]),
                'max_continuous_percentage' => 100,
                'current_continuous_seconds' => 0,
                'interruption_count' => 0,
                'verified_completion' => true,
                'verified_at' => Carbon::now(),
            ]
        );
    }

    /**
     * Check if a lesson type is a video type requiring watch verification
     */
    public function isVideoLesson(string $lessonType): bool
    {
        return in_array($lessonType, [
            'video',
            'youtube',
            'vimeo',
            'google_drive',
            'html5',
        ]);
    }

    /**
     * Parse duration string (HH:MM:SS) to seconds
     */
    private function parseDurationToSeconds(string $duration): int
    {
        $parts = explode(':', $duration);

        if (count($parts) === 3) {
            return ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
        }

        if (count($parts) === 2) {
            return ($parts[0] * 60) + $parts[1];
        }

        return (int) $duration;
    }
}
