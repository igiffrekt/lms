<?php

namespace App\Services;

use App\Mail\ExamScheduledMail;
use App\Models\Exam;
use App\Models\ExamParticipant;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

/**
 * ExamNotificationService
 *
 * Handles email notifications for exam participants.
 */
class ExamNotificationService
{
    /**
     * Send notifications to all participants of an exam.
     *
     * @param Exam $exam
     * @return int Number of notifications sent
     */
    public function notifyParticipants(Exam $exam): int
    {
        $count = 0;

        foreach ($exam->participants as $participant) {
            try {
                Mail::to($participant->email)->queue(new ExamScheduledMail($exam, $participant));

                // Update notified_at timestamp
                $exam->participants()->updateExistingPivot($participant->id, [
                    'notified_at' => now(),
                ]);

                $count++;
            } catch (\Exception $e) {
                Log::error('Failed to send exam notification', [
                    'exam_id' => $exam->id,
                    'user_id' => $participant->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $count;
    }

    /**
     * Send notifications to specific new participants.
     *
     * @param Exam $exam
     * @param array $userIds
     * @return int Number of notifications sent
     */
    public function notifyNewParticipants(Exam $exam, array $userIds): int
    {
        $count = 0;
        $users = User::whereIn('id', $userIds)->get();

        foreach ($users as $user) {
            try {
                Mail::to($user->email)->queue(new ExamScheduledMail($exam, $user));

                // Update notified_at timestamp
                ExamParticipant::where('exam_id', $exam->id)
                    ->where('user_id', $user->id)
                    ->update(['notified_at' => now()]);

                $count++;
            } catch (\Exception $e) {
                Log::error('Failed to send exam notification to new participant', [
                    'exam_id' => $exam->id,
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $count;
    }

    /**
     * Resend notification to a specific participant.
     *
     * @param Exam $exam
     * @param User $user
     * @return bool
     */
    public function resendNotification(Exam $exam, User $user): bool
    {
        try {
            Mail::to($user->email)->queue(new ExamScheduledMail($exam, $user));

            // Update notified_at timestamp
            $exam->participants()->updateExistingPivot($user->id, [
                'notified_at' => now(),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to resend exam notification', [
                'exam_id' => $exam->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send notifications to participants who haven't been notified yet.
     *
     * @param Exam $exam
     * @return int Number of notifications sent
     */
    public function notifyPendingParticipants(Exam $exam): int
    {
        $count = 0;

        $pendingParticipants = $exam->examParticipants()
            ->whereNull('notified_at')
            ->with('user')
            ->get();

        foreach ($pendingParticipants as $participant) {
            if ($participant->user) {
                try {
                    Mail::to($participant->user->email)->queue(
                        new ExamScheduledMail($exam, $participant->user)
                    );

                    $participant->update(['notified_at' => now()]);
                    $count++;
                } catch (\Exception $e) {
                    Log::error('Failed to send pending exam notification', [
                        'exam_id' => $exam->id,
                        'user_id' => $participant->user_id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        return $count;
    }
}
