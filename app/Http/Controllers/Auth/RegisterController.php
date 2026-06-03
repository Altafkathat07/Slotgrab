<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Auth\Events\Registered; // ✅ Import Registered event
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/login';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'g-recaptcha-response' => ['required'], // ✅ captcha required
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',  // ✅ Role assign
            'status' => 'pending', // optional, jaise business me use hua
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        // ✅ Captcha verification
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        if (empty($result['success']) || $result['success'] !== true) {
            return back()->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])
                         ->withInput();
        }

        // ✅ Create user
        $user = $this->create($request->all());

        // ✅ Fire registered event to send verification email
        event(new Registered($user));

        // ✅ Redirect to verification notice instead of logging in
        return redirect()->route('verification.notice')
                         ->with('success', 'Account created! Please verify your email before logging in.');
    }
}
