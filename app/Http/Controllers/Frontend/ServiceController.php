<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Business;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Business::where('status', 'approved')
            ->where('role', 'business');

        // ✅ Search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $businesses = $query->paginate(12);

        return view('frontend.services', compact('businesses', 'search'));
    }
}
