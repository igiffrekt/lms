<?php
/**
 * Temporary script to delete quiz submission
 * DELETE THIS FILE AFTER USE!
 */

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\Watch_history;
use App\Models\Lesson;

$email = 'igiffrekt@gmail.com';

// Find user
$user = User::where('email', $email)->first();

if (!$user) {
    die("User not found: $email");
}

echo "<h2>User found: {$user->name} (ID: {$user->id})</h2>";

// Find quiz submissions
$submissions = QuizSubmission::where('user_id', $user->id)->get();

echo "<h3>Quiz Submissions:</h3>";
echo "<ul>";

foreach ($submissions as $sub) {
    $quiz = Quiz::find($sub->quiz_id);
    $quizTitle = $quiz ? $quiz->title : 'Unknown Quiz';
    echo "<li>Submission ID: {$sub->id}, Quiz ID: {$sub->quiz_id}, Quiz: {$quizTitle}</li>";
}
echo "</ul>";

// Check if delete action is requested
if (isset($_GET['delete']) && $_GET['delete'] == 'yes') {
    $quizId = $_GET['quiz_id'] ?? null;

    if ($quizId) {
        // Delete specific quiz submission
        $deleted = QuizSubmission::where('user_id', $user->id)
            ->where('quiz_id', $quizId)
            ->delete();

        echo "<p style='color: green;'><strong>Deleted {$deleted} submission(s) for Quiz ID: {$quizId}</strong></p>";

        // Also remove from watch history if needed
        $lesson = Lesson::where('lesson_src', $quizId)->where('lesson_type', 'quiz')->first();
        if ($lesson) {
            $watchHistory = Watch_history::where('student_id', $user->id)->first();
            if ($watchHistory && $watchHistory->completed_lesson) {
                $completedLessons = json_decode($watchHistory->completed_lesson, true) ?? [];
                $completedLessons = array_filter($completedLessons, function($id) use ($lesson) {
                    return $id != $lesson->id;
                });
                $watchHistory->completed_lesson = json_encode(array_values($completedLessons));
                $watchHistory->save();
                echo "<p style='color: green;'>Also removed lesson {$lesson->id} from watch history</p>";
            }
        }

        echo "<p><a href='delete_quiz_submission.php'>Back to list</a></p>";
    }
} else {
    // Show delete links
    echo "<h3>Delete Actions:</h3>";
    foreach ($submissions as $sub) {
        $quiz = Quiz::find($sub->quiz_id);
        $quizTitle = $quiz ? $quiz->title : 'Unknown Quiz';
        echo "<p><a href='?delete=yes&quiz_id={$sub->quiz_id}' onclick=\"return confirm('Are you sure you want to delete this submission?');\">Delete: {$quizTitle}</a></p>";
    }
}

echo "<hr>";
echo "<p style='color: red;'><strong>WARNING: Delete this file (delete_quiz_submission.php) after use!</strong></p>";
