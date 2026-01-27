<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * UserGroupController
 *
 * Manages CRUD operations for user groups.
 * User groups categorize users by role (FEL-01 to FEL-07).
 */
class UserGroupController extends Controller
{
    /**
     * Display a listing of user groups.
     */
    public function index()
    {
        $page_data['user_groups'] = UserGroup::orderBy('sort_order', 'asc')
            ->paginate(15);

        return view('admin.user_groups.index', $page_data);
    }

    /**
     * Show the form for creating a new user group.
     */
    public function create()
    {
        // Form rendered in modal
    }

    /**
     * Store a newly created user group.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'slug' => 'nullable|unique:user_groups,slug|max:100',
            'description' => 'nullable|max:500',
            'is_free' => 'nullable|boolean',
            'requires_payment' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Auto-generate slug from name if not provided
        $slug = $request->slug ?: Str::slug($request->name);

        // Check if slug already exists
        if (UserGroup::where('slug', $slug)->count() > 0) {
            return redirect()->route('admin.user-groups.index')
                ->with('error', get_phrase('A user group with this name already exists. Please use a different name.'));
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'is_free' => $request->has('is_free') ? 1 : 0,
            'requires_payment' => $request->has('requires_payment') ? 1 : 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'sort_order' => $request->sort_order ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        UserGroup::insert($data);

        return redirect()->route('admin.user-groups.index')
            ->with('success', get_phrase('User group created successfully'));
    }

    /**
     * Show the form for editing the specified user group.
     */
    public function edit($id)
    {
        // Form rendered in modal
    }

    /**
     * Update the specified user group.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'slug' => 'nullable|max:100|unique:user_groups,slug,' . $id,
            'description' => 'nullable|max:500',
            'is_free' => 'nullable|boolean',
            'requires_payment' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $userGroup = UserGroup::findOrFail($id);

        // Auto-generate slug from name if not provided
        $slug = $request->slug ?: Str::slug($request->name);

        // Check if slug already exists (excluding current record)
        if (UserGroup::where('slug', $slug)->where('id', '!=', $id)->count() > 0) {
            return redirect()->route('admin.user-groups.index')
                ->with('error', get_phrase('A user group with this name already exists. Please use a different name.'));
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'is_free' => $request->has('is_free') ? 1 : 0,
            'requires_payment' => $request->has('requires_payment') ? 1 : 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'sort_order' => $request->sort_order ?? $userGroup->sort_order,
            'updated_at' => now(),
        ];

        $userGroup->update($data);

        return redirect()->route('admin.user-groups.index')
            ->with('success', get_phrase('User group updated successfully'));
    }

    /**
     * Remove the specified user group.
     */
    public function delete($id)
    {
        $userGroup = UserGroup::findOrFail($id);

        // Check if any users are assigned to this group
        if ($userGroup->users()->count() > 0) {
            return redirect()->route('admin.user-groups.index')
                ->with('error', get_phrase('Cannot delete user group because it has assigned users.'));
        }

        $userGroup->delete();

        return redirect()->route('admin.user-groups.index')
            ->with('success', get_phrase('User group deleted successfully'));
    }
}
