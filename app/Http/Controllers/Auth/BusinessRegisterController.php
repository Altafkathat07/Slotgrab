<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Models\Category;
use App\Models\Business; // Use your Business model
use App\Models\SubCategory;

class BusinessRegisterController extends Controller
{
    public function create()
    {
        $categories = Category::with('subcategories')->get();
        return view('auth.busniess_register', compact('categories'));
    }

  public function store(Request $request)
{
    $request->validate([
        'name'            => 'required|string|max:255',
        'business_name'   => 'required|string|max:255',
        'email'           => 'required|string|email|max:255|unique:users',
        'password'        => 'required|string|min:6|confirmed',
        'logo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'profile_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'banner'          => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        'address'         => 'required|string|max:255',
        'certificate'     => 'required|mimetypes:application/pdf,image/jpeg,image/png,image/webp|max:10096',
        'category_id'     => 'required|exists:categories,id',
        'subcategory_id'  => 'nullable|exists:sub_categories,id',
        'about_us'        => 'nullable|string', 
        'latitude'        => 'nullable|numeric',    
        'longitude'       => 'nullable|numeric',
        'g-recaptcha-response' => 'required', // ✅ Captcha required
    ]);

    // ✅ Captcha Verify
    $response = \Illuminate\Support\Facades\Http::asForm()->post(
        'https://www.google.com/recaptcha/api/siteverify',
        [
            'secret'   => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]
    );

    $result = $response->json();

    if (empty($result['success']) || $result['success'] !== true) {
        return back()->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])
                     ->withInput();
    }

    // ✅ Yaha se tumhara original register logic start
    $data = [
        'name'              => $request->name,
        'business_name'     => $request->business_name,
        'email'             => $request->email,
        'password'          => Hash::make($request->password),
        'address'           => $request->address,
        'about_us'          => $request->about_us,
        'role'              => 'business',
        'status'            => 'pending',
        'latitude'          => $request->latitude,
        'longitude'         => $request->longitude, 
        'email_verified_at' => null,
        'remember_token'    => null,
        'category_id'       => $request->category_id,
        'sub_category_id'   => $request->subcategory_id,
    ];

    // File uploads
    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/logos'), $filename);
        $data['logo'] = 'assets/logos/' . $filename;
    }

    if ($request->hasFile('profile_image')) {
        $file = $request->file('profile_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/profiles'), $filename);
        $data['profile_image'] = 'assets/profiles/' . $filename;
    }

    if ($request->hasFile('banner')) {
        $file = $request->file('banner');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/banners'), $filename);
        $data['banner'] = 'assets/banners/' . $filename;
    }
    
    if ($request->hasFile('certificate')) {
        $file = $request->file('certificate');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/certificates'), $filename);
        $data['certificate'] = 'assets/certificates/' . $filename;
    }

    $business = Business::create($data);

    event(new Registered($business));

    return redirect()->route('verification.notice')
        ->with('success', 'Business registered successfully! Please verify your email before logging in.');
}


    public function getSubcategories($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)->get();
        return response()->json($subcategories);
    }

    public function profile()
    {
        $user = Auth::user();
        $business = Business::where('user_id', $user->id)->with(['category','subcategory'])->first();

        return view('profile.index', compact('user','business'));
    }

}
