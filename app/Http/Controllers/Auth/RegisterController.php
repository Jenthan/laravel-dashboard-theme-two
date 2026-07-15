<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Backend\Client;
use App\Models\Backend\Role;
use App\Providers\RouteServiceProvider;
use App\Models\Backend\User;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function showRegisterForm(Request $request)
    {

        return view('backend.user.register');
    }

    public function showOtpForm(Request $request)
    {
        return view('backend.user.otp');
    }

    public function showOtpMailForm($id){

        $error = false;
        $currentTime = Carbon::now();  // Get current time
        if($id){
            // Query the database directly using DB facade
            $otp = DB::table('user_otps')
            ->where('otp_token', $id)
            ->where('expired_time', '>=', $currentTime)
            ->first();

            if($otp){
                try {
                    $user = Client::find($otp->client_id);
                    $user->email_activated = 1;
                    $user->update();
                } catch (\Exception $e) {
                    $error = true;
                }

            }else {
                $error = true;
            }
        }else{
            $error = true;
        }

        if($error == true){
            return redirect()->route('not-found-error');
        }else{
            return view('backend.user.otp_mail');
        }

       // dd($otp,$currentTime);
    }

    public function performRegistration(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required',
            'mobile_number_country_code' => 'required',
            'phoneNumber' => 'required|numeric|digits_between:10,15',
            'selected_country' => 'required',
        ], [
            'first_name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'phoneNumber.required' => 'The phone number field is required.',
            'mobile_number_country_code.required' => 'The country field is required.',
            'selected_country.required' => 'The country field is required.',
        ]);

        // Extract country details and combine them with the phone number
        $country = $request->input('selected_country'); // "+94 , LK"
        list($dial_code, $countryName) = explode(' , ', $country);
        $phone_number = $dial_code . $request->input('phoneNumber');

        // Prepare user data
        $userData = [
            'first_name' => $request->get('first_name'),
            'email' => $request->get('email'),
            'password' => bcrypt($request->get('password')),
            'mobile_no' => $phone_number,
            'address' => $countryName,
            'country_name' => $countryName,
            'created_date' => Carbon::today()->toDateString(),
        ];

        // Handle client creation and OTP generation
        DB::transaction(function () use ($userData, $request) {
            try {
                // Create the client record
                $user = Client::create($userData);

                // Generate OTP and insert it into the user_otps table
                $uuid = Str::uuid();
                $expirationMinutes = config('app.account_active_expired');
                DB::table('user_otps')->insert([
                    'otp_token' => $uuid,
                    'otp_type' => 'email',
                    'created_time' => Carbon::now(),
                    'expired_time' => Carbon::now()->addMinutes($expirationMinutes),
                    'client_id' => $user->id,
                ]);

                // Send the activation email
                $this->sendActivationEmail($request->email, $uuid);

            } catch (\Exception $e) {
                // In case of failure, roll back transaction and delete user
                DB::rollBack();
                if (isset($user)) {
                    $user->delete();
                }
                throw $e;  // Rethrow the exception after rollback
            }
        });

        return redirect()->back()->with('success', 'Account Activation Mail was sent successfully');
    }

    private function sendActivationEmail($email, $uuid)
    {
        $url = config('app.url') . '/otp-mail/' . $uuid;
        $domain = config('app.url');
        $logo = $domain . '/' . config('app.logo', 'assets/images/logo-icon.png');
        $companyName = config('app.company_name', 'Default Company');
        $contactusEmail = config('app.contactusMail', 'support@bullefx.com');
        $faqContent = 'You can also chat with a real live human during our operating hours...';
        $buttonContent = 'Welcome to ' .  $companyName  . ' where advanced trading meets innovation! To ensure the security and activation of your account, we kindly request you to verify your email address. Click the button below to activate you client account. This link will be expired shortly';  // Fixed the typo here

        try {
            $currentYear = date('Y');
            Mail::mailer('smtp')->send('email.accountactive', [
                'url' => $url,
                'companyName' => $companyName,
                'contactusEmail' => $contactusEmail,
                'faqContent' => $faqContent,
                'buttonContent' => $buttonContent,  // Fixed the typo here
                'year' => $currentYear,
            ], function ($message) use ($email) {
                $message->to($email)
                    ->subject('Account Activation');
            });
        } catch (\Exception $e) {
            // Log error if the email fails (optional)
            \Log::error("Failed to send activation email: " . $e->getMessage());
            throw $e;
        }
    }


    public function shownotFoundError(){

        return view('errors.error');
    }
}
