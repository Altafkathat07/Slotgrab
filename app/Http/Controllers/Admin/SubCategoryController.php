<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $search = $request->input('search');

        $subcategories = SubCategory::with('category')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.subcategories.index', compact('subcategories'));
    }

    // Create
    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.subcategories.create', compact('categories'));
    }

    // Store
  public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'      => 'required|in:active,inactive',
    ]);

    // Create new SubCategory object
    $subcategory = new SubCategory();
    $subcategory->name = $request->name;
    $subcategory->category_id = $request->category_id;
    $subcategory->status = $request->status;

    // Handle image upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Ensure folder exists
        $destination = public_path('assets/subcategories');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        // Assign path to model
        $subcategory->image = 'assets/subcategories/' . $filename;
    }

    // Save to database
    $subcategory->save();

    return redirect()->route('admin.subcategories.index')->with('success', 'SubCategory created successfully.');
}

    // Edit
    public function edit($id)
    {
        $subcategory = SubCategory::findOrFail($id);
        $categories = Category::where('status', 'active')->get();
        return view('admin.subcategories.edit', compact('subcategory', 'categories'));
    }

    // Update
 public function update(Request $request, $id)
{
    $subcategory = SubCategory::findOrFail($id);

    $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'      => 'required|in:active,inactive',
    ]);

    // Assign basic fields
    $subcategory->name = $request->name;
    $subcategory->category_id = $request->category_id;
    $subcategory->status = $request->status;

    // Handle image upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Ensure folder exists
        $destination = public_path('assets/subcategories');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        // Optional: Delete old image if exists
        if ($subcategory->image && file_exists(public_path($subcategory->image))) {
            unlink(public_path($subcategory->image));
        }

        // Assign new image path
        $subcategory->image = 'assets/subcategories/' . $filename;
    }

    // Save changes
    $subcategory->save();

    return redirect()->route('admin.subcategories.index')->with('success', 'SubCategory updated successfully.');
}


    // Destroy
    public function destroy($id)
    {
        $subcategory = SubCategory::findOrFail($id);

        // Optional: image delete
        if ($subcategory->image && file_exists(public_path($subcategory->image))) {
            unlink(public_path($subcategory->image));
        }

        $subcategory->delete();

        return redirect()->route('admin.subcategories.index')->with('success', 'SubCategory deleted successfully.');
    }
}
