<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\UserGroup;
use App\Models\Tier;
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
                ->withErrors(['num_questions' => "Nincs eleg kerdes. Elerheto: {$available}"]);
        }

        Exam::create($validated);

        Session::flash('success', get_phrase('Vizsga sikeresen letrehozva.'));
        return redirect()->route('admin.exam.index');
    }

    /**
     * Show exam edit form.
     */
    public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        $criteria = json_decode($exam->question_criteria, true) ?? [];

        // Count existing attempts for warning
        $attemptCount = $exam->attempts()->count();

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
            'question_category_ids' => 'nullable|array',
            'question_category_ids.*' => 'exists:exam_categories,id',
            'difficulty_min' => 'nullable|integer|min:1|max:5',
            'difficulty_max' => 'nullable|integer|min:1|max:5',
        ]);

        $validated['randomize_questions'] = $request->boolean('randomize_questions', true);
        $validated['randomize_answers'] = $request->boolean('randomize_answers', true);
        $validated['is_practice_required'] = $request->boolean('is_practice_required', false);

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
                ->withErrors(['num_questions' => "Nincs eleg kerdes. Elerheto: {$available}"]);
        }

        $exam->update($validated);

        Session::flash('success', get_phrase('Vizsga sikeresen frissitve.'));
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
}
