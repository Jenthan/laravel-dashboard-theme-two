<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Backend\Loginactivitylog;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(Request $request)
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('backend.home');
        } elseif (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        } elseif (Auth::guard('admin')->check()) {
            return redirect()->route('backend.home');
        }else{
            return view('backend.user.login');
        }
    }

    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

            $credentials = $request->only('email', 'password');

        // Authenticate a regular user
        if (auth()->guard('admin')->attempt($credentials)) {
            // Get the IP address
            $ipAddress = $request->ip();

            // Get the browser/user-agent details
            $userAgent = $request->header('User-Agent');

            DB::table('login_activity_logs')->insert([
                'ip' => $ipAddress,
                'browser_details' => $userAgent,
                'user_id' => auth()->guard('admin')->user()->id,
                'user_name' => auth()->guard('admin')->user()->first_name,
                'login_date_time' => now(),
            ]);
            return redirect()->route('backend.home');
        }

        if (auth()->guard('client')->attempt($credentials)) {
            // Get the IP address
            $ipAddress = $request->ip();

            // Get the browser/user-agent details
            $userAgent = $request->header('User-Agent');


            DB::table('client_login_activity_logs')->insert([
                'ip' => $ipAddress,
                'browser_details' => $userAgent,
                'client_id' => auth()->guard('client')->user()->id,
                'client_name' => auth()->guard('client')->user()->first_name,
                'login_date_time' => now(),
            ]);

            return redirect()->route('client.dashboard');
        } else {
            // Log the failure for debugging
            Log::error('Client authentication failed', ['credentials' => $credentials]);
            return redirect()->back()->withErrors([
                'loginError' => 'Invalid credentials for client login.',
            ]);
        }

//            // Check if the email is activated
//            $user = DB::table('users')->where('email', $request->email)->first();
//
//            if (!$user) {
//                return redirect()->back()->withErrors([
//                    'loginError' => 'Email not found.',
//                ]);
//            }
//
//            if ($user->email_activated != 1) {
//                return redirect()->back()->withErrors([
//                    'loginError' => 'Your account is not activated. Please check your email for activation instructions.',
//                ]);
//            }
//
//        if (Auth::attempt($credentials)) {
//            if ($request->get('returnUrl')) {
//                return redirect()->away($request->get('returnUrl'));
//            } else {
//
//                // Get the IP address
//                $ipAddress = $request->ip();
//
//                // Get the browser/user-agent details
//                $userAgent = $request->header('User-Agent');
//
//                DB::table('login_activity_logs')->insert([
//                    'ip' => $ipAddress,
//                    'browser_details' => $userAgent,
//                    'user_id' => \Illuminate\Support\Facades\Auth::id(),
//                    'login_date_time' => now(),
//                ]);
//                return redirect()->route('backend.home');
//            }
//        }

        return redirect()->back()->withErrors([
            'loginError' => 'Oppes! You have entered invalid credentials',
            'returnUrl' => $request->get('returnUrl')
        ]);
    }
}
