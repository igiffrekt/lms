<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tier;
use App\Models\TierAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TierAssignmentController extends Controller
{
    /**
     * List users with their current tier (FEL-08)
     */
    public function index()
    {
        $users = User::with('currentTier.tier')
            ->whereIn('role', ['student', 'instructor']) // relevant roles
            ->paginate(20);

        $tiers = Tier::active()->orderBy('sort_order')->get();

        return view('admin.tier_assignments.index', compact('users', 'tiers'));
    }

    /**
     * Assign tier to user (FEL-08)
     */
    public function assign(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tier_id' => 'required|exists:tiers,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = User::findOrFail($validated['user_id']);

        // Close current assignment (FEL-09 - history)
        TierAssignment::where('user_id', $user->id)
            ->whereNull('valid_until')
            ->update(['valid_until' => now()]);

        // Create new assignment
        TierAssignment::create([
            'user_id' => $user->id,
            'tier_id' => $validated['tier_id'],
            'assigned_at' => now(),
            'assigned_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('message', get_phrase('Keretbesorolas frissitve'));
    }

    /**
     * View user's tier history (FEL-09)
     */
    public function history($userId)
    {
        $user = User::findOrFail($userId);
        $history = $user->tierHistory()->with('tier', 'assignedBy')->get();

        return view('admin.tier_assignments.history', compact('user', 'history'));
    }

    /**
     * Manage tiers
     */
    public function tiers()
    {
        $tiers = Tier::withCount('tierAssignments')->orderBy('sort_order')->get();

        return view('admin.tier_assignments.tiers', compact('tiers'));
    }

    /**
     * Store new tier
     */
    public function storeTier(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Tier::create($validated);

        return back()->with('message', get_phrase('Keret letrehozva'));
    }

    /**
     * Update tier
     */
    public function updateTier(Request $request, $id)
    {
        $tier = Tier::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $tier->update($validated);

        return back()->with('message', get_phrase('Keret frissitve'));
    }

    /**
     * Delete tier
     */
    public function deleteTier($id)
    {
        $tier = Tier::findOrFail($id);

        // Check if tier has assignments
        if ($tier->tierAssignments()->exists()) {
            return back()->with('error', get_phrase('A keret nem torolheto, mert van hozza rendelt felhasznalo'));
        }

        $tier->delete();

        return back()->with('message', get_phrase('Keret torolve'));
    }
}
