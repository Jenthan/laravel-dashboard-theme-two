<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Exception;
class ForgotPasswordController extends Controller
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function showForgetPasswordForm(): View
    {
        return view('auth.forgetPassword');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function submitForgetPasswordForm(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);
        try {

            $token = Str::random(64);
            $expirationMinutes = config('app.account_active_expired');

            DB::table('password_resets')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_time' => Carbon::now(),
                'expired_time' => Carbon::now()->addMinutes($expirationMinutes),
            ]);

            $nameUrl = '/reset-password/';
            $url = config('app.url') . $nameUrl . $token;
            $domain =config('app.url');
            $logo = $domain.'/'.config('app.logo', 'assets/images/logo-icon.png');
            // $user->delete();
            // dd($url,$domain);

            $companyName = config('app.company_name', 'Default Company');
            $contactusEmail = config('app.contactusMail', 'contactus@contactus.com');
            $faqContant = 'You can also chat with a real live human during our operating hours.
           they can answer questions about account or help you with your meditation practice.';
            $buttonContant = 'We hope our product will lead you, like many other before you. to a place where
                            yourideas where your ideas can spark and grow.n a place where you’ll find all
                            your inspiration needs. before we get started, we’ll need to verify your email.';

            $currentYear = date('Y');

            Mail::send('email.forgetPassword', [
                'url' => $url,
                'companyName' => $companyName,
                'contactusEmail' => $contactusEmail,
                'faqContant' => $faqContant,
                'buttonContant' => $buttonContant,
                'year' =>  $currentYear,
            ], function ($message) use ($request) {
                $message->to($request->email);
                $message->subject('Reset Password');
            });

            // return response()->json(['status' => 'success', 'message' => 'Email sent successfully']);
        } catch (Exception $e) {

            return redirect()->back()
                ->withErrors(['error' => 'Your password reset Email Cannot send please contact System Administrator.'])
                ->withInput();

        }

        return redirect()->back()->with('success','Password Reset Mail was sent successfully');
    }
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function showResetPasswordForm($token): View
    {
        return view('auth.forgetPasswordLink', ['token' => $token]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function submitResetPasswordForm(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        $updatePassword = DB::table('password_resets')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ])
            ->first();

        if (!$updatePassword) {
            return back()->withInput()->with('error', 'Invalid token!');
        }

        $user = User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        return redirect('/login')->with('message', 'Your password has been changed!');
    }
}
