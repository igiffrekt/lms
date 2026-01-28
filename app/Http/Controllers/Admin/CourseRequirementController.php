<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseRequirement;
use App\Models\UserGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * CourseRequirementController
 *
 * Kurzus-követelmények adminisztrációs kezelője.
 * Lehetővé teszi az adminisztrátor számára, hogy kurzusokat
 * kötelezővé, opcionálissá vagy ajánlottá tegyen felhasználói csoportok számára.
 */
class CourseRequirementController extends Controller
{
    /**
     * Display a listing of course requirements.
     */
    public function index(Request $request)
    {
        $query = CourseRequirement::with(['course', 'userGroup', 'createdBy']);

        // Filter by user group
        if ($request->has('user_group') && $request->user_group !== '') {
            if ($request->user_group === 'all') {
                $query->whereNull('user_group_id');
            } else {
                $query->where('user_group_id', $request->user_group);
            }
        }

        // Filter by type
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $now = now();
            switch ($request->status) {
                case 'active':
                    $query->where(function ($q) use ($now) {
                        $q->where(function ($q2) use ($now) {
                            $q2->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                        });
                    })->where(function ($q) use ($now) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                    });
                    break;
                case 'expired':
                    $query->where('ends_at', '<', $now);
                    break;
                case 'future':
                    $query->where('starts_at', '>', $now);
                    break;
            }
        }

        $page_data['requirements'] = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $page_data['user_groups'] = UserGroup::active()->orderBy('sort_order', 'asc')->get();

        return view('admin.course_requirements.index', $page_data);
    }

    /**
     * Show the form for creating a new course requirement.
     */
    public function create()
    {
        $page_data['courses'] = Course::where('status', 'active')
            ->orderBy('title', 'asc')
            ->get();
        $page_data['user_groups'] = UserGroup::active()
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin.course_requirements.create', $page_data);
    }

    /**
     * Store a newly created course requirement.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'user_group_id' => 'nullable|exists:user_groups,id',
            'type' => 'required|in:mandatory,optional,recommended',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'description' => 'nullable|string|max:1000',
        ]);

        // Convert empty string to null for user_group_id
        $userGroupId = $request->user_group_id ?: null;

        CourseRequirement::create([
            'course_id' => $request->course_id,
            'user_group_id' => $userGroupId,
            'type' => $request->type,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        Session::flash('success', get_phrase('Kurzus követelmény sikeresen létrehozva.'));
        return redirect()->route('admin.course-requirements.index');
    }

    /**
     * Show the form for editing the specified course requirement.
     */
    public function edit($id)
    {
        $page_data['requirement'] = CourseRequirement::findOrFail($id);
        $page_data['courses'] = Course::where('status', 'active')
            ->orderBy('title', 'asc')
            ->get();
        $page_data['user_groups'] = UserGroup::active()
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin.course_requirements.edit', $page_data);
    }

    /**
     * Update the specified course requirement.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'user_group_id' => 'nullable|exists:user_groups,id',
            'type' => 'required|in:mandatory,optional,recommended',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'description' => 'nullable|string|max:1000',
        ]);

        $requirement = CourseRequirement::findOrFail($id);

        // Convert empty string to null for user_group_id
        $userGroupId = $request->user_group_id ?: null;

        $requirement->update([
            'course_id' => $request->course_id,
            'user_group_id' => $userGroupId,
            'type' => $request->type,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'description' => $request->description,
        ]);

        Session::flash('success', get_phrase('Kurzus követelmény sikeresen frissítve.'));
        return redirect()->route('admin.course-requirements.index');
    }

    /**
     * Remove the specified course requirement.
     */
    public function destroy($id)
    {
        $requirement = CourseRequirement::findOrFail($id);
        $requirement->delete();

        Session::flash('success', get_phrase('Kurzus követelmény sikeresen törölve.'));
        return redirect()->route('admin.course-requirements.index');
    }
}
