<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserLicense;
use App\Models\LicenseType;
use App\Models\User;
use App\Services\LicenseService;
use App\Services\CreditPointService;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * UserLicenseController
 *
 * Manages user license assignments and credit point awards.
 * Admin interface for license management (LIC-01 through LIC-08).
 */
class UserLicenseController extends Controller
{
    protected LicenseService $licenseService;
    protected CreditPointService $creditPointService;

    public function __construct(LicenseService $licenseService, CreditPointService $creditPointService)
    {
        $this->licenseService = $licenseService;
        $this->creditPointService = $creditPointService;
    }

    /**
     * Display a listing of user licenses with filtering.
     */
    public function index(Request $request)
    {
        $query = UserLicense::with(['user', 'licenseType']);

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by license type
        if ($request->filled('license_type_id')) {
            $query->where('license_type_id', $request->license_type_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'expired') {
                $query->where('valid_until', '<', Carbon::today())
                      ->where('status', '!=', 'suspended');
            } elseif ($request->status === 'active') {
                $query->where('status', 'active')
                      ->where('valid_until', '>=', Carbon::today());
            } else {
                $query->where('status', $request->status);
            }
        }

        $page_data['user_licenses'] = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        // For dropdowns
        $page_data['license_types'] = LicenseType::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();

        $page_data['users'] = User::select('id', 'name', 'email')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.user_licenses.index', $page_data);
    }

    /**
     * Show the form for creating a new user license.
     */
    public function create()
    {
        $page_data['license_types'] = LicenseType::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();

        $page_data['users'] = User::select('id', 'name', 'email')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.user_licenses.create', $page_data);
    }

    /**
     * Store a newly created user license.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'license_type_id' => 'required|exists:license_types,id',
            'valid_from' => 'nullable|date',
        ]);

        try {
            $validFrom = $request->valid_from ? new \DateTime($request->valid_from) : null;

            $this->licenseService->assignLicense(
                $request->user_id,
                $request->license_type_id,
                $validFrom
            );

            return redirect()->route('admin.user-licenses.index')
                ->with('success', get_phrase('Licenc sikeresen hozzárendelve'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', get_phrase('Hiba: ') . $e->getMessage());
        }
    }

    /**
     * Display the specified user license with credit history.
     */
    public function show($id)
    {
        $page_data['license'] = UserLicense::with(['user', 'licenseType', 'creditPointTransactions'])
            ->findOrFail($id);

        $page_data['credit_history'] = $this->creditPointService->getHistory($page_data['license']);
        $page_data['remaining_points'] = $this->creditPointService->getRemainingPoints($page_data['license']);

        return view('admin.user_licenses.show', $page_data);
    }

    /**
     * Show the form for editing the specified user license.
     */
    public function edit($id)
    {
        $page_data['license'] = UserLicense::with(['user', 'licenseType'])->findOrFail($id);

        return view('admin.user_licenses.edit', $page_data);
    }

    /**
     * Update the specified user license.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'status' => 'required|in:active,suspended,expired',
        ]);

        $license = UserLicense::findOrFail($id);

        $license->update([
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.user-licenses.index')
            ->with('success', get_phrase('Licenc sikeresen frissítve'));
    }

    /**
     * Remove the specified user license.
     */
    public function delete($id)
    {
        $license = UserLicense::findOrFail($id);

        // Check if there are credit transactions
        if ($license->creditPointTransactions()->count() > 0) {
            return redirect()->route('admin.user-licenses.index')
                ->with('error', get_phrase('Nem törölhető, mert van hozzá kapcsolódó kreditpont tranzakció.'));
        }

        $license->delete();

        return redirect()->route('admin.user-licenses.index')
            ->with('success', get_phrase('Licenc sikeresen törölve'));
    }

    /**
     * Show form for manually awarding credit points (LIC-06).
     */
    public function manualCredit($id)
    {
        $page_data['license'] = UserLicense::with(['user', 'licenseType'])->findOrFail($id);
        $page_data['remaining_points'] = $this->creditPointService->getRemainingPoints($page_data['license']);

        return view('admin.user_licenses.manual_credit', $page_data);
    }

    /**
     * Store manual credit point award.
     */
    public function storeManualCredit(Request $request, $id)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
            'description' => 'required|string|max:500',
        ]);

        $license = UserLicense::findOrFail($id);

        try {
            $this->creditPointService->manualAward(
                $license,
                $request->points,
                $request->description,
                auth()->id()
            );

            return redirect()->route('admin.user-licenses.show', $id)
                ->with('success', get_phrase('Kreditpont sikeresen hozzáadva'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', get_phrase('Hiba: ') . $e->getMessage());
        }
    }
}
