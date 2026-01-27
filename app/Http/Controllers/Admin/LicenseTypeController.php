<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LicenseType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * LicenseTypeController
 *
 * Manages CRUD operations for license types.
 * License types define credit requirements and renewal periods.
 */
class LicenseTypeController extends Controller
{
    /**
     * Display a listing of license types.
     */
    public function index()
    {
        $page_data['license_types'] = LicenseType::orderBy('sort_order', 'asc')
            ->paginate(15);

        return view('admin.license_types.index', $page_data);
    }

    /**
     * Show the form for creating a new license type.
     */
    public function create()
    {
        // Form rendered in modal
    }

    /**
     * Store a newly created license type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'slug' => 'nullable|unique:license_types,slug|max:100',
            'description' => 'nullable|max:500',
            'credit_points_required' => 'required|integer|min:0',
            'renewal_period_months' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Auto-generate slug from name if not provided
        $slug = $request->slug ?: Str::slug($request->name);

        // Check if slug already exists
        if (LicenseType::where('slug', $slug)->count() > 0) {
            return redirect()->route('admin.license-types.index')
                ->with('error', get_phrase('A license type with this name already exists. Please use a different name.'));
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'credit_points_required' => $request->credit_points_required,
            'renewal_period_months' => $request->renewal_period_months,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'sort_order' => $request->sort_order ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        LicenseType::insert($data);

        return redirect()->route('admin.license-types.index')
            ->with('success', get_phrase('License type created successfully'));
    }

    /**
     * Show the form for editing the specified license type.
     */
    public function edit($id)
    {
        // Form rendered in modal
    }

    /**
     * Update the specified license type.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'slug' => 'nullable|max:100|unique:license_types,slug,' . $id,
            'description' => 'nullable|max:500',
            'credit_points_required' => 'required|integer|min:0',
            'renewal_period_months' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $licenseType = LicenseType::findOrFail($id);

        // Auto-generate slug from name if not provided
        $slug = $request->slug ?: Str::slug($request->name);

        // Check if slug already exists (excluding current record)
        if (LicenseType::where('slug', $slug)->where('id', '!=', $id)->count() > 0) {
            return redirect()->route('admin.license-types.index')
                ->with('error', get_phrase('A license type with this name already exists. Please use a different name.'));
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'credit_points_required' => $request->credit_points_required,
            'renewal_period_months' => $request->renewal_period_months,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'sort_order' => $request->sort_order ?? $licenseType->sort_order,
            'updated_at' => now(),
        ];

        $licenseType->update($data);

        return redirect()->route('admin.license-types.index')
            ->with('success', get_phrase('License type updated successfully'));
    }

    /**
     * Remove the specified license type.
     */
    public function delete($id)
    {
        $licenseType = LicenseType::findOrFail($id);

        // Check if any user licenses exist for this type
        if ($licenseType->userLicenses()->count() > 0) {
            return redirect()->route('admin.license-types.index')
                ->with('error', get_phrase('Cannot delete license type because it has existing user licenses.'));
        }

        $licenseType->delete();

        return redirect()->route('admin.license-types.index')
            ->with('success', get_phrase('License type deleted successfully'));
    }
}
