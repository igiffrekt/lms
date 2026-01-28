<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExamCategoryController extends Controller
{
    /**
     * Display a listing of exam categories.
     */
    public function index()
    {
        // Get root categories with their children, ordered by sort_order
        $categories = ExamCategory::with(['children' => function ($query) {
            $query->orderBy('sort_order', 'asc');
        }, 'questions'])
            ->roots()
            ->orderBy('sort_order', 'asc')
            ->paginate(20);

        return view('admin.exam_category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new exam category.
     */
    public function create()
    {
        // Get all active categories for parent dropdown
        $parentCategories = ExamCategory::active()
            ->roots()
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.exam_category.create', compact('parentCategories'));
    }

    /**
     * Store a newly created exam category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'nullable|max:255|unique:exam_categories,slug',
            'description' => 'nullable|max:1000',
            'parent_id' => 'nullable|exists:exam_categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Auto-generate slug if not provided
        $slug = $request->slug ?: Str::slug($request->name);

        // Check for duplicate slug
        if (ExamCategory::where('slug', $slug)->exists()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ez a slug mar letezik. Kerem valasszon masikat.');
        }

        ExamCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'parent_id' => $request->parent_id ?: null,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.exam_category.index')
            ->with('success', 'Kategoria sikeresen letrehozva.');
    }

    /**
     * Show the form for editing the specified exam category.
     */
    public function edit($id)
    {
        $category = ExamCategory::with('questions')->findOrFail($id);

        // Get all active root categories except current category for parent dropdown
        $parentCategories = ExamCategory::active()
            ->roots()
            ->where('id', '!=', $id)
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.exam_category.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified exam category.
     */
    public function update(Request $request, $id)
    {
        $category = ExamCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'nullable|max:255|unique:exam_categories,slug,' . $id,
            'description' => 'nullable|max:1000',
            'parent_id' => 'nullable|exists:exam_categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Prevent self-reference as parent
        if ($request->parent_id == $id) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'A kategoria nem lehet a sajat szuloje.');
        }

        // Auto-generate slug if not provided
        $slug = $request->slug ?: Str::slug($request->name);

        // Check for duplicate slug (excluding current)
        if (ExamCategory::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ez a slug mar letezik. Kerem valasszon masikat.');
        }

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'parent_id' => $request->parent_id ?: null,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.exam_category.index')
            ->with('success', 'Kategoria sikeresen frissitve.');
    }

    /**
     * Remove the specified exam category.
     */
    public function delete($id)
    {
        $category = ExamCategory::with(['questions', 'children'])->findOrFail($id);

        // Check if category has questions
        if ($category->questions->count() > 0) {
            return redirect()->route('admin.exam_category.index')
                ->with('error', 'A kategoria nem torolheto, mert kerdesek tartoznak hozza. Eloszor torolje vagy helyezze at a kerdeseket.');
        }

        // Check if category has children
        if ($category->children->count() > 0) {
            return redirect()->route('admin.exam_category.index')
                ->with('error', 'A kategoria nem torolheto, mert alkategoriak tartoznak hozza. Eloszor torolje az alkategoriakat.');
        }

        $category->delete();

        return redirect()->route('admin.exam_category.index')
            ->with('success', 'Kategoria sikeresen torolve.');
    }

    /**
     * Toggle the active status of the specified exam category.
     */
    public function toggle_status($id)
    {
        $category = ExamCategory::findOrFail($id);

        $category->update([
            'is_active' => !$category->is_active,
        ]);

        $status = $category->is_active ? 'aktivalva' : 'inaktivalva';

        return redirect()->route('admin.exam_category.index')
            ->with('success', "Kategoria sikeresen {$status}.");
    }
}
