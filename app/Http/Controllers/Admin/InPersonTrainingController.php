<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InPersonTraining;
use App\Models\InPersonTrainingRegistration;
use App\Models\UserGroup;
use App\Services\CreditPointService;
use App\Services\LicenseService;
use Illuminate\Http\Request;

class InPersonTrainingController extends Controller
{
    protected CreditPointService $creditPointService;
    protected LicenseService $licenseService;

    public function __construct(CreditPointService $creditPointService, LicenseService $licenseService)
    {
        $this->creditPointService = $creditPointService;
        $this->licenseService = $licenseService;
    }

    /**
     * List all trainings
     */
    public function index()
    {
        $trainings = InPersonTraining::withCount('registrations')
            ->orderByDesc('starts_at')
            ->paginate(15);

        return view('admin.in_person_trainings.index', compact('trainings'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $userGroups = UserGroup::active()->get();

        return view('admin.in_person_trainings.create', compact('userGroups'));
    }

    /**
     * Store new training
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:200',
            'starts_at' => 'required|date|after:now',
            'ends_at' => 'required|date|after:starts_at',
            'max_participants' => 'nullable|integer|min:1',
            'credit_points' => 'nullable|integer|min:0',
            'target_user_group_id' => 'nullable|exists:user_groups,id',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'scheduled';
        $validated['credit_points'] = $validated['credit_points'] ?? 0;

        InPersonTraining::create($validated);

        return redirect()->route('admin.in.person.trainings')->with('message', get_phrase('Kepzes letrehozva'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $training = InPersonTraining::findOrFail($id);
        $userGroups = UserGroup::active()->get();

        return view('admin.in_person_trainings.edit', compact('training', 'userGroups'));
    }

    /**
     * Update training
     */
    public function update(Request $request, $id)
    {
        $training = InPersonTraining::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:200',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'max_participants' => 'nullable|integer|min:1',
            'credit_points' => 'nullable|integer|min:0',
            'target_user_group_id' => 'nullable|exists:user_groups,id',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
        ]);

        $validated['credit_points'] = $validated['credit_points'] ?? 0;

        $training->update($validated);

        return redirect()->route('admin.in.person.trainings')->with('message', get_phrase('Kepzes frissitve'));
    }

    /**
     * Delete training
     */
    public function delete($id)
    {
        $training = InPersonTraining::findOrFail($id);

        // Check if there are registrations
        if ($training->registrations()->whereIn('status', ['registered', 'attended', 'completed'])->exists()) {
            return back()->with('error', get_phrase('A kepzes nem torolheto, mert vannak jelentkezok'));
        }

        $training->delete();

        return redirect()->route('admin.in.person.trainings')->with('message', get_phrase('Kepzes torolve'));
    }

    /**
     * View registrations and mark completion (FEL-13)
     */
    public function registrations($trainingId)
    {
        $training = InPersonTraining::with('registrations.user')->findOrFail($trainingId);

        return view('admin.in_person_trainings.registrations', compact('training'));
    }

    /**
     * Mark registration as completed (FEL-13)
     */
    public function markComplete(Request $request, $registrationId)
    {
        $registration = InPersonTrainingRegistration::findOrFail($registrationId);

        $registration->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completed_by' => auth()->id(),
        ]);

        // Award credit points if training has them
        if ($registration->training->credit_points > 0) {
            $licenses = $this->licenseService->getUserLicenses($registration->user_id)
                ->where('status', 'active');

            foreach ($licenses as $license) {
                // Check if not already awarded
                if (!$this->creditPointService->alreadyAwarded($license, 'in_person_training', $registration->training_id)) {
                    $this->creditPointService->awardPoints(
                        $license,
                        $registration->training->credit_points,
                        'in_person_training',
                        $registration->training_id,
                        "Személyes képzés: {$registration->training->title}"
                    );
                }
            }
        }

        return back()->with('message', get_phrase('Teljesites rogzitve'));
    }

    /**
     * Mark registration as attended
     */
    public function markAttended($registrationId)
    {
        $registration = InPersonTrainingRegistration::findOrFail($registrationId);

        $registration->update(['status' => 'attended']);

        return back()->with('message', get_phrase('Reszvetel rogzitve'));
    }

    /**
     * Mark registration as no show
     */
    public function markNoShow($registrationId)
    {
        $registration = InPersonTrainingRegistration::findOrFail($registrationId);

        $registration->update(['status' => 'no_show']);

        return back()->with('message', get_phrase('Meg nem jeles rogzitve'));
    }
}
