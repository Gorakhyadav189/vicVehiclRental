<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleCategoryController extends Controller
{
    /**
     * Display categories.
     */
    public function index()
    {
        $categories = VehicleCategory::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }


    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.categories.create');
    }


    /**
     * Store category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:vehicle_categories,name',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->has('status'),
        ];


        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/categories'),
                $imageName
            );

            $data['image'] = $imageName;
        }


        VehicleCategory::create($data);


        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }


    /**
     * Display category.
     */
    public function show(VehicleCategory $category)
    {
        return view('admin.categories.show', compact('category'));
    }


    /**
     * Show edit form.
     */
    public function edit(VehicleCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }


    /**
     * Update category.
     */
    public function update(Request $request, VehicleCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:vehicle_categories,name,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->has('status'),
        ];


        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/categories'),
                $imageName
            );

            $data['image'] = $imageName;
        }


        $category->update($data);


        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }


    /**
     * Delete category.
     */
    public function destroy(VehicleCategory $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}