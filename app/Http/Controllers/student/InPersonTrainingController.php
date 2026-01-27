<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\InPersonTraining;
use App\Models\InPersonTrainingRegistration;
use Illuminate\Http\Request;

class InPersonTrainingController extends Controller
{
    /**
     * List available trainings (FEL-12)
     */
    public function index()
    {
        $user = auth()->user();

        // Get trainings that are scheduled and in the future
        $trainings = InPersonTraining::where('status', 'scheduled')
            ->where('starts_at', '>', now())
            ->when($user->user_group_id, function($q) use ($user) {
                // Filter by target user group if user has a group
                $q->where(function($q2) use ($user) {
                    $q2->whereNull('target_user_group_id')
                       ->orWhere('target_user_group_id', $user->user_group_id);
                });
            })
            ->orderBy('starts_at')
            ->paginate(10);

        // Get user's existing registrations
        $myRegistrations = InPersonTrainingRegistration::where('user_id', $user->id)
            ->pluck('training_id');

        return view('frontend.' . get_frontend_settings('theme') . '.student.in_person_trainings.index',
            compact('trainings', 'myRegistrations'));
    }

    /**
     * Register for training (FEL-12)
     */
    public function register($trainingId)
    {
        $user = auth()->user();
        $training = InPersonTraining::findOrFail($trainingId);

        // Check capacity
        if ($training->available_spots !== null && $training->available_spots <= 0) {
            return back()->with('error', get_phrase('A kepzes betelt'));
        }

        // Check if already registered
        $exists = InPersonTrainingRegistration::where('training_id', $trainingId)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return back()->with('error', get_phrase('Mar jelentkeztel erre a kepzesre'));
        }

        // Create registration
        InPersonTrainingRegistration::create([
            'training_id' => $trainingId,
            'user_id' => $user->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        return back()->with('success', get_phrase('Sikeres jelentkezes'));
    }

    /**
     * Cancel registration
     */
    public function cancel($trainingId)
    {
        $registration = InPersonTrainingRegistration::where('training_id', $trainingId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', get_phrase('Jelentkezes visszavonva'));
    }

    /**
     * View my registrations
     */
    public function myRegistrations()
    {
        $registrations = auth()->user()
            ->inPersonTrainingRegistrations()
            ->with('training')
            ->orderByDesc('registered_at')
            ->paginate(10);

        return view('frontend.' . get_frontend_settings('theme') . '.student.in_person_trainings.my_registrations',
            compact('registrations'));
    }
}
