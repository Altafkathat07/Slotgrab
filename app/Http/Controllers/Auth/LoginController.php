<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // ✅ Custom login method override
    public function login(Request $request)
    {
        // Pehle default validation (email, password etc.)
        $this->validateLogin($request);

        // ✅ Captcha verify with Google API
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        if (empty($result['success']) || $result['success'] !== true) {
            return back()->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])
                        ->withInput($request->only($this->username(), 'remember'));
        }

        // ✅ Captcha pass -> proceed with default login attempt
        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // Agar login fail ho gaya
        return $this->sendFailedLoginResponse($request);
    }

    protected function authenticated(Request $request, $user)
    {
        $setting = Setting::first();

        if ($user->role === 'business') {
            if ($user->status === 'pending') {
                auth()->logout();
                return redirect()->route('login')->with([
                    'status_message' => 'Your account is pending approval by admin.',
                    'status_type'    => 'warning'
                ]);
            } elseif ($user->status === 'rejected') {
                auth()->logout();
                return redirect()->route('login')->with([
                    'status_message' => 'Your account request has been rejected by admin.',
                    'status_type'    => 'danger'
                ]);
            }
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'business') {
            return redirect()->route('business.dashboard');
        } elseif ($user->role === 'customer') {
            return redirect('/'); // 👈 Customer ko home par redirect karenge
        }

        return redirect('/')->with(compact('setting'));
    }
}
