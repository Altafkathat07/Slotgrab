<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request; // <-- Yeh line add karein

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    protected $redirectTo = '/login'; // Or '/login' after successful verification

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // OLD: $this->middleware('auth');
        // NEW: We apply 'auth' middleware ONLY to 'verify' and 'resend' methods.
        // The 'show' method (verification.notice) will now be accessible to guests.
        $this->middleware('auth')->only(['verify', 'resend']);
        
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    /**
     * Display the email verification notice.
     *
     * We override this method to allow guests (not logged-in users)
     * to see the verification page after registration.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function show(Request $request)
    {
        // If a user is logged in AND is already verified, redirect them away.
        if ($request->user() && $request->user()->hasVerifiedEmail()) {
            return redirect($this->redirectPath());
        }

        // Otherwise, show the verification notice view.
        // This works for both logged-in-but-unverified users and guests.
        return view('auth.verify');
    }
}