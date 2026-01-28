<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamParticipant;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use App\Models\UserGroup;
use App\Models\Tier;
use App\Services\ExamNotificationService;
use App\Services\ExamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

/**
 * ExamController
 *
 * Admin CRUD for standalone exams with scheduling, types, and question selection.
 * Implements VIZ-01 (scheduling), VIZ-02 (types), VIZ-03 (status),
 * VIZ-09/10 (randomization), VIZ-14 (solutions), VIZ-19/20 (pass criteria).
 */
class ExamController extends Controller
{
    /**
     * Exam type labels (Hungarian).
     */
    protected array $types = [
        'regular' => 'Rendes vizsga',
        'retake' => 'Potvizsga',
        'practice' => 'Gyakorlo',
    ];

    /**
     * Exam status labels (Hungarian).
     */
    protected array $statuses = [
        'inactive' => 'Inaktiv',
        'open' => 'Nyitott',
        'closed' => 'Lezart',
        'deleted' => 'Torolt',
    ];

    /**
     * Solution display options (Hungarian).
     */
    protected array $solutionOptions = [
        'immediately' => 'Azonnal',
        'after_close' => 'Vizsga lezarasa utan',
        'never' => 'Soha',
    ];

    public function __construct(
        protected ExamService $examService
    ) {}

    /**
     * List all exams with filters.
     */
    public function index(Request $request)
    {
        $query = Exam::query()
            ->with(['targetUserGroup', 'creator'])
            ->where('status', '!=', 'deleted');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $exams = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.exam.index', [
            'exams' => $exams,
            'types' => $this->types,
            'statuses' => $this->statuses,
        ]);
    }

    /**
     * Show exam creation form.
     */
    public function create()
    {
        return view('admin.exam.create', [
            'categories' => ExamCategory::active()->orderBy('name')->get(),
            'userGroups' => UserGroup::active()->orderBy('name')->get(),
            'tiers' => Tier::orderBy('name')->get(),
            'types' => $this->types,
            'solutionOptions' => $this->solutionOptions,
            'courses' => Course::where('status', 'active')->orderBy('title')->get(),
            'users' => User::whereIn('role', ['student', 'user'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new exam.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:regular,retake,practice',
            'status' => 'required|in:inactive,open,closed',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'duration_minutes' => 'required|integer|min:1|max:480',
            'num_questions' => 'required|integer|min:1|max:200',
            'pass_percentage' => 'required|integer|min:0|max:100',
            'pass_percentage_beginner' => 'nullable|integer|min:0|max:100',
            'show_solutions' => 'required|in:immediately,after_close,never',
            'randomize_questions' => 'boolean',
            'randomize_answers' => 'boolean',
            'max_attempts' => 'required|integer|min:1|max:10',
            'target_user_group_id' => 'nullable|exists:user_groups,id',
            'target_tier_id' => 'nullable|exists:tiers,id',
            'credit_points' => 'nullable|integer|min:0|max:100',
            'is_practice_required' => 'boolean',
            // Course-based question source
            'course_id' => 'nullable|exists:courses,id',
            'quiz_id' => 'nullable|exists:quizzes,id',
            'notify_participants' => 'boolean',
            'participant_ids' => 'nullable|array',
            'participant_ids.*' => 'exists:users,id',
            // Question selection filters
            'question_category_ids' => 'nullable|array',
            'question_category_ids.*' => 'exists:exam_categories,id',
            'difficulty_min' => 'nullable|integer|min:1|max:5',
            'difficulty_max' => 'nullable|integer|min:1|max:5',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['title']);
        $validated['created_by'] = auth()->id();
        $validated['randomize_questions'] = $request->boolean('randomize_questions', true);
        $validated['randomize_answers'] = $request->boolean('randomize_answers', true);
        $validated['is_practice_required'] = $request->boolean('is_practice_required', false);
        $validated['notify_participants'] = $request->boolean('notify_participants', true);

        // Handle course-based quiz questions vs category-based questions
        if ($request->filled('quiz_id')) {
            // Use quiz questions - verify question count
            $quizQuestionCount = Question::where('quiz_id', $request->quiz_id)->count();
            if ($quizQuestionCount < $validated['num_questions']) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['num_questions' => "Nincs elég kérdés a kvízben. Elérhető: {$quizQuestionCount}"]);
            }
            $validated['course_id'] = $request->course_id;
            $validated['quiz_id'] = $request->quiz_id;
            $validated['question_criteria'] = null;
        } else {
            // Store question selection criteria in JSON (for dynamic selection at exam time)
            $validated['question_criteria'] = json_encode([
                'category_ids' => $request->question_category_ids,
                'difficulty_min' => $request->difficulty_min,
                'difficulty_max' => $request->difficulty_max,
            ]);

            // Verify enough questions available
            $available = $this->examService->getAvailableQuestionCount([
                'category_ids' => $request->question_category_ids,
                'difficulty_min' => $request->difficulty_min,
                'difficulty_max' => $request->difficulty_max,
            ]);

            if ($available < $validated['num_questions']) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['num_questions' => "Nincs elég kérdés. Elérhető: {$available}"]);
            }
        }

        // Remove participant_ids from validated data (not a column)
        $participantIds = $request->input('participant_ids', []);
        unset($validated['participant_ids']);

        $exam = Exam::create($validated);

        // Add participants
        if (!empty($participantIds)) {
            foreach ($participantIds as $userId) {
                ExamParticipant::create([
                    'exam_id' => $exam->id,
                    'user_id' => $userId,
                    'status' => 'invited',
                ]);
            }

            // Send notifications if enabled
            if ($validated['notify_participants']) {
                $notificationService = app(ExamNotificationService::class);
                $notificationService->notifyParticipants($exam);
            }
        }

        Session::flash('success', get_phrase('Vizsga sikeresen létrehozva.'));
        return redirect()->route('admin.exam.index');
    }

    /**
     * Show exam edit form.
     */
    public function edit($id)
    {
        $exam = Exam::with(['participants', 'course', 'quiz'])->findOrFail($id);
        $criteria = json_decode($exam->question_criteria, true) ?? [];

        // Count existing attempts for warning
        $attemptCount = $exam->attempts()->count();

        // Get quizzes for selected course
        $quizzes = collect();
        if ($exam->course_id) {
            $quizzes = Quiz::whereHas('section', function ($q) use ($exam) {
                $q->where('course_id', $exam->course_id);
            })->orderBy('title')->get();
        }

        return view('admin.exam.edit', [
            'exam' => $exam,
            'categories' => ExamCategory::active()->orderBy('name')->get(),
            'userGroups' => UserGroup::active()->orderBy('name')->get(),
            'tiers' => Tier::orderBy('name')->get(),
            'types' => $this->types,
            'statuses' => $this->statuses,
            'solutionOptions' => $this->solutionOptions,
            'selectedCategories' => $criteria['category_ids'] ?? [],
            'difficultyMin' => $criteria['difficulty_min'] ?? null,
            'difficultyMax' => $criteria['difficulty_max'] ?? null,
            'attemptCount' => $attemptCount,
            'courses' => Course::where('status', 'active')->orderBy('title')->get(),
            'quizzes' => $quizzes,
            'users' => User::whereIn('role', ['student', 'user'])->orderBy('name')->get(),
            'selectedParticipantIds' => $exam->participants->pluck('id')->toArray(),
        ]);
    }

    /**
     * Update an existing exam.
     */
    public function update(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:regular,retake,practice',
            'status' => 'required|in:inactive,open,closed,deleted',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'duration_minutes' => 'required|integer|min:1|max:480',
            'num_questions' => 'required|integer|min:1|max:200',
            'pass_percentage' => 'required|integer|min:0|max:100',
            'pass_percentage_beginner' => 'nullable|integer|min:0|max:100',
            'show_solutions' => 'required|in:immediately,after_close,never',
            'randomize_questions' => 'boolean',
            'randomize_answers' => 'boolean',
            'max_attempts' => 'required|integer|min:1|max:10',
            'target_user_group_id' => 'nullable|exists:user_groups,id',
            'target_tier_id' => 'nullable|exists:tiers,id',
            'credit_points' => 'nullable|integer|min:0|max:100',
            'is_practice_required' => 'boolean',
            // Course-based question source
            'course_id' => 'nullable|exists:courses,id',
            'quiz_id' => 'nullable|exists:quizzes,id',
            'notify_participants' => 'boolean',
            'participant_ids' => 'nullable|array',
            'participant_ids.*' => 'exists:users,id',
            'question_category_ids' => 'nullable|array',
            'question_category_ids.*' => 'exists:exam_categories,id',
            'difficulty_min' => 'nullable|integer|min:1|max:5',
            'difficulty_max' => 'nullable|integer|min:1|max:5',
        ]);

        $validated['randomize_questions'] = $request->boolean('randomize_questions', true);
        $validated['randomize_answers'] = $request->boolean('randomize_answers', true);
        $validated['is_practice_required'] = $request->boolean('is_practice_required', false);
        $validated['notify_participants'] = $request->boolean('notify_participants', true);

        // Handle course-based quiz questions vs category-based questions
        if ($request->filled('quiz_id')) {
            // Use quiz questions - verify question count
            $quizQuestionCount = Question::where('quiz_id', $request->quiz_id)->count();
            if ($quizQuestionCount < $validated['num_questions']) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['num_questions' => "Nincs elég kérdés a kvízben. Elérhető: {$quizQuestionCount}"]);
            }
            $validated['course_id'] = $request->course_id;
            $validated['quiz_id'] = $request->quiz_id;
            $validated['question_criteria'] = null;
        } else {
            $validated['course_id'] = null;
            $validated['quiz_id'] = null;
            $validated['question_criteria'] = json_encode([
                'category_ids' => $request->question_category_ids,
                'difficulty_min' => $request->difficulty_min,
                'difficulty_max' => $request->difficulty_max,
            ]);

            // Verify enough questions available
            $available = $this->examService->getAvailableQuestionCount([
                'category_ids' => $request->question_category_ids,
                'difficulty_min' => $request->difficulty_min,
                'difficulty_max' => $request->difficulty_max,
            ]);

            if ($available < $validated['num_questions']) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['num_questions' => "Nincs elég kérdés. Elérhető: {$available}"]);
            }
        }

        // Remove participant_ids from validated data (not a column)
        $participantIds = $request->input('participant_ids', []);
        unset($validated['participant_ids']);

        $exam->update($validated);

        // Sync participants
        $currentParticipantIds = $exam->participants()->pluck('users.id')->toArray();
        $newParticipantIds = array_diff($participantIds, $currentParticipantIds);

        // Remove participants no longer in list
        ExamParticipant::where('exam_id', $exam->id)
            ->whereNotIn('user_id', $participantIds)
            ->delete();

        // Add new participants
        foreach ($newParticipantIds as $userId) {
            ExamParticipant::create([
                'exam_id' => $exam->id,
                'user_id' => $userId,
                'status' => 'invited',
            ]);
        }

        // Notify new participants if enabled
        if (!empty($newParticipantIds) && $validated['notify_participants']) {
            $notificationService = app(ExamNotificationService::class);
            $notificationService->notifyNewParticipants($exam, $newParticipantIds);
        }

        Session::flash('success', get_phrase('Vizsga sikeresen frissítve.'));
        return redirect()->route('admin.exam.index');
    }

    /**
     * Soft delete an exam (set status to 'deleted').
     */
    public function delete($id)
    {
        $exam = Exam::findOrFail($id);

        // Soft delete - just change status
        $exam->update(['status' => 'deleted']);

        Session::flash('success', get_phrase('Vizsga torolve.'));
        return redirect()->route('admin.exam.index');
    }

    /**
     * Toggle exam status between 'inactive' and 'open'.
     */
    public function toggle_status($id)
    {
        $exam = Exam::findOrFail($id);

        // Toggle between inactive and open
        $newStatus = $exam->status === 'open' ? 'inactive' : 'open';
        $exam->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'label' => $this->statuses[$newStatus] ?? $newStatus,
        ]);
    }

    /**
     * AJAX endpoint for previewing available questions based on filters.
     */
    public function questionPreview(Request $request)
    {
        $filters = [
            'category_ids' => $request->category_ids,
            'difficulty_min' => $request->difficulty_min,
            'difficulty_max' => $request->difficulty_max,
        ];

        $count = $this->examService->getAvailableQuestionCount($filters);
        $stats = $this->examService->getQuestionStatsByCategory($request->category_ids);

        return response()->json([
            'available_count' => $count,
            'stats' => $stats,
        ]);
    }

    /**
     * AJAX endpoint to get quizzes for a specific course.
     */
    public function getQuizzesForCourse($courseId)
    {
        $quizzes = Quiz::whereHas('section', function ($query) use ($courseId) {
            $query->where('course_id', $courseId);
        })->orderBy('title')->get();

        $options = '<option value="">' . get_phrase('Válassz kvízt...') . '</option>';
        foreach ($quizzes as $quiz) {
            $questionCount = $quiz->questions()->count();
            $options .= '<option value="' . $quiz->id . '">' . htmlspecialchars($quiz->title) . ' (' . $questionCount . ' kérdés)</option>';
        }

        return response()->json([
            'options' => $options,
            'quizzes' => $quizzes,
        ]);
    }

    /**
     * AJAX endpoint to preview questions for a specific quiz.
     */
    public function getQuestionsPreview($quizId)
    {
        $quiz = Quiz::with('questions')->findOrFail($quizId);
        $questions = $quiz->questions;

        $totalPoints = $questions->sum(function ($q) {
            return $q->points ?? 1;
        });

        return response()->json([
            'count' => $questions->count(),
            'total_points' => $totalPoints,
            'questions' => $questions->map(function ($q) {
                return [
                    'id' => $q->id,
                    'title' => strip_tags($q->title),
                    'type' => $q->type,
                    'points' => $q->points ?? 1,
                ];
            }),
        ]);
    }
}
