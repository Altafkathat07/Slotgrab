<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserManagementController extends Controller
{
    public function customers(Request $request)
    {
        $query = User::where('role', 'customer');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $customers = $query->orderByDesc('updated_at')->paginate(10);
        return view('admin.users.customers', compact('customers'));
    }

    public function businesses(Request $request)
    {
        $query = User::where('role', 'business');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $businesses = $query->orderByDesc('updated_at')->paginate(10);
        return view('admin.users.businesses', compact('businesses'));
    }

    public function showCustomer(User $user)
    {
        if ($user->role !== 'customer') {
            abort(404);
        }

        return view('admin.users.customer-profile', compact('user'));
    }


    public function showBusiness(User $user)
    {
        // Only allow viewing business users
        if ($user->role !== 'business') {
            abort(404);
        }

        return view('admin.users.business-profile', compact('user'));
    }


    public function updateStatus(Request $request, User $user)
{
$request->validate([
'status' => 'required|in:pending,approved,rejected',
]);

$user->status = $request->status;
$user->save();

return back()->with('success', 'User status updated successfully.');
}
}