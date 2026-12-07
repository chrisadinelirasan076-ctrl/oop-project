<?php

namespace App\Http\Controllers;

use App\Models\FacilityCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityCategoryController extends Controller
{
    public function index(): View
    {
        $categories = FacilityCategory::withCount(['facilities', 'damageReports'])->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:40', 'unique:facility_categories,code'],
            'icon' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        FacilityCategory::create($data);

        return redirect()->route('admin.categories.index')->with('success', "Category '{$data['name']}' created successfully.");
    }

    public function edit(FacilityCategory $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, FacilityCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:40', 'unique:facility_categories,code,'.$category->id],
            'icon' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', "Category '{$category->name}' updated successfully.");
    }

    public function destroy(FacilityCategory $category): RedirectResponse
    {
        if ($category->facilities()->count() > 0) {
            return back()->with('error', "Cannot delete category '{$category->name}' because equipment items belong to it.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
