<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categories = Category::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })->orderBy('id','desc')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }


public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        
        // File ko direct public/assets/categories me move karenge
        $file->move(public_path('assets/categories'), $filename);

        // DB me save
        $category = new Category();
        $category->name = $request->name;
        $category->image = 'assets/categories/' . $filename; // path save karna hai
        $category->save();
    }

    return redirect()->back()->with('success', 'Category created successfully!');
}



    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

 public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name'   => 'required|string|max:255',
        'image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:active,inactive'
    ]);

    $path = $category->image; // existing image path

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Move new image to public/assets/categories
        $file->move(public_path('assets/categories'), $filename);

        // Update path
        $path = 'assets/categories/' . $filename;
    }

    $category->update([
        'name'   => $request->name,
        'image'  => $path,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
}


    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
