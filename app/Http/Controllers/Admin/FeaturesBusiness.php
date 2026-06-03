<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Business;
use App\Models\Category;

class FeaturesBusiness extends Controller
{
        public function featureBusiness(Request $request)
    {
        $query = Business::with(['category', 'subCategory'])
        ->where('role', 'business');

    if ($search = $request->input('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%$search%");
        });
    }

    $businesses = $query->orderByDesc('updated_at')->paginate(10);

    return view('admin.featurebusiness', compact('businesses'));
    }

    public function updateFeatured(Request $request)
{
    $featuredIds = $request->input('featured', []);

    // Reset all first
    Business::query()->update(['featured' => false]);

    // Mark selected as featured
    Business::whereIn('id', $featuredIds)->update(['featured' => true]);

    return back()->with('success', 'Featured businesses updated!');
}

public function featureCategory(Request $request)
{
    // ✅ Eager load sub-categories
    $query = Category::with('subCategories'); // plural hi hona chahiye

    if ($search = $request->input('search')) {
        $query->where('name', 'like', "%$search%");
    }

    $categories = $query->orderByDesc('updated_at')->paginate(10);

    return view('admin.featureCategory', compact('categories'));
}

public function updateFeaturedCategory(Request $request)
{
    $featuredIds = $request->input('featured', []);

    // Reset all categories first
    Category::query()->update(['featured' => false]);

    // Mark selected categories as featured
    if (!empty($featuredIds)) {
        Category::whereIn('id', $featuredIds)->update(['featured' => true]);
    }

    return back()->with('success', 'Featured categories updated!');
}


}
