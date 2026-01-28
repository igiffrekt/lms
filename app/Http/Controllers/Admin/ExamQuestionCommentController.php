<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamQuestionComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * ExamQuestionCommentController
 *
 * Admin CRUD for managing question comments/feedback from students.
 * Allows admins to review, respond to, and manage user feedback on exam questions.
 *
 * Implements VIZ-16: Question comment management.
 */
class ExamQuestionCommentController extends Controller
{
    /**
     * Comment status labels (Hungarian).
     */
    protected array $statuses = [
        'pending' => 'Feldolgozasra var',
        'reviewed' => 'Atnezte',
        'resolved' => 'Megoldva',
    ];

    /**
     * List all comments with filters.
     */
    public function index(Request $request)
    {
        $query = ExamQuestionComment::with(['question', 'user', 'attempt.exam']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search in comment text
        if ($request->filled('search')) {
            $query->where('comment', 'like', '%' . $request->search . '%');
        }

        $comments = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.exam_comment.index', [
            'comments' => $comments,
            'statuses' => $this->statuses,
            'pendingCount' => ExamQuestionComment::where('status', 'pending')->count(),
        ]);
    }

    /**
     * Show single comment detail with response form.
     */
    public function show($id)
    {
        $comment = ExamQuestionComment::with(['question', 'user', 'attempt.exam'])
            ->findOrFail($id);

        return view('admin.exam_comment.show', [
            'comment' => $comment,
            'statuses' => $this->statuses,
        ]);
    }

    /**
     * Update comment status and admin response.
     */
    public function respond(Request $request, $id)
    {
        $comment = ExamQuestionComment::findOrFail($id);

        $request->validate([
            'admin_response' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,reviewed,resolved',
        ]);

        $comment->update([
            'admin_response' => $request->admin_response,
            'status' => $request->status,
        ]);

        Session::flash('success', get_phrase('Valasz mentve.'));
        return redirect()->route('admin.exam_comment.index');
    }

    /**
     * Delete a comment.
     */
    public function delete($id)
    {
        ExamQuestionComment::findOrFail($id)->delete();

        Session::flash('success', get_phrase('Megjegyzes torolve.'));
        return redirect()->route('admin.exam_comment.index');
    }

    /**
     * Bulk update status for multiple comments.
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'exists:exam_question_comments,id',
            'status' => 'required|in:pending,reviewed,resolved',
        ]);

        ExamQuestionComment::whereIn('id', $request->comment_ids)
            ->update(['status' => $request->status]);

        Session::flash('success', get_phrase('Statusz frissitve.'));
        return redirect()->route('admin.exam_comment.index');
    }
}
