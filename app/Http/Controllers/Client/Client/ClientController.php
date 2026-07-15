<?php

namespace App\Http\Controllers\Client\Client;

use App\Http\Controllers\Client\Core\CoreController as CoreController;

use App\Models\Backend\Client;
use App\Models\User as PerantUser;
use App\Traits\CaptureIpTrait;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use jeremykenedy\LaravelRoles\Models\Role;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Backend\User;

class ClientController extends CoreController
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    protected function Save()
    {
       // dd($this->request->all());
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

        if($id){


            $baseValidationRules = [
                'first_name' => 'required|string|max:255',
                'dob' => 'required',
                'gender' => 'required',
                'address' => 'required',
                'postal_code' => 'required',
                'employment_status' => 'required',
                'country_name' => 'required|string|max:255',
            ];

            $baseValidationMessages = [
                'first_name.required' => 'The name field is required.',
                'dob.required' => 'The Date of Birth field is required.',
                'gender.required' => 'This gender field is required.',
                'address.required' => 'Address is required.',
                'postal_code.required' => 'Postal Code field is required.',
                'country_name.required' => 'The country field is required.',
            ];

                // Check employment status to add extra fields if employed
            if ($this->request->get('employment_status') !== 'Unemployed' && $this->request->get('employment_status') !== 'student') {
                $additionalRules = [
                    'company_name' => 'required',
                    'position' => 'required',
                    'industry' => 'required',
                ];

                $additionalMessages = [
                    'company_name.required' => 'Company Name is required.',
                    'position.required' => 'Position field is required.',
                    'industry.required' => 'Industry field is required.',
                ];

                // Merge additional rules and messages if employment status requires it
                $validationRules = array_merge($baseValidationRules, $additionalRules);
                $validationMessages = array_merge($baseValidationMessages, $additionalMessages);
            } else {
                $validationRules = $baseValidationRules;
                $validationMessages = $baseValidationMessages;
            }

            // Validate with merged rules and messages
            $this->request->validate($validationRules, $validationMessages);


            $this->recordModel = Client::find($id);
            // Fill model with validated data and save
            $this->recordModel->first_name = $this->request->get('first_name');
            $this->recordModel->last_name = $this->request->get('last_name');
            $this->recordModel->date_of_birth = $this->request->get('dob');
            $this->recordModel->gender = $this->request->get('gender');
            $this->recordModel->address = $this->request->get('address');
            $this->recordModel->postal_code = $this->request->get('postal_code');
            $this->recordModel->employment_status = $this->request->get('employment_status');
            $this->recordModel->country_name = $this->request->get('country_name');
            $this->recordModel->company_name = $this->request->get('company_name');
            $this->recordModel->position = $this->request->get('position');
            $this->recordModel->industry = $this->request->get('industry');
            $this->recordModel->kyc_approve_status = $this->request->get('kyc_approve_status');

            if($this->request->get('kyc_approve_status') == 1){
                $todayDate = Carbon::today()->toDateString();
                $this->recordModel->kyc_approve_date = $todayDate;
            }

            if($this->request->get('employment_status') == 'Unemployed' || $this->request->get('employment_status') == 'student'){
                $this->recordModel->company_name = null;
                $this->recordModel->position = null;
                $this->recordModel->industry = null;
            }

            //dd($this->recordModel);

            if ($this->request->hasFile('identity_proof')) {

                $fileName = 'identity_proof_'.$this->request->file('identity_proof')->getClientOriginalName();
                $this->request->file('identity_proof')->move(public_path('storage/'.$moduleName.'/'),$fileName);
                $identity_proof = 'storage/'.$moduleName.'/'.$fileName;
                $this->recordModel->identity_proof = $identity_proof;

            }

            if ($this->request->hasFile('address_proof')) {

                $fileName = 'address_proof'.$this->request->file('address_proof')->getClientOriginalName();
                $this->request->file('address_proof')->move(public_path('storage/'.$moduleName.'/'),$fileName);
                $address_proof = 'storage/'.$moduleName.'/'.$fileName;
                $this->recordModel->address_proof = $address_proof;
            }

            $this->recordModel->save();

            // Store original data before applying new changes
            $originalData = $this->recordModel->getOriginal();

            $this->BeforeSave($originalData,$id);
            $this->set('id', $id);
            $this->AfterSave(); //This function will be called after create/update a record
            return redirect()->route('backend.backend',[$moduleName,'Edit',$id])->with('success', 'Record Successfully Saved!');

        }else{

            $this->request->validate([
                'first_name' => 'required|string|max:255',
                'email' => 'required|email|unique:clients,email',
                'password' => 'required',
                'phoneNumber' => 'required|numeric|digits_between:10,15',
                'country_name' => 'required|string|max:255',
            ], [
                'first_name.required' => 'The name field is required.',
                'email.required' => 'The email field is required.',
                'email.unique' => 'This email is already registered.',
                'password.required' => 'Passwords is required.',
                'phoneNumber.required' => 'The phone number field is required.',
                'country_name.required' => 'The country field is required.',
            ]);

            try {
                // Generate a UUID and retrieve expiration time from config
                $todayDate = Carbon::today()->toDateString();
                $identity_proof = null;
                $address_proof = null;
                if ($this->request->hasFile('identity_proof')) {

                    $fileName = 'identity_proof_'.$this->request->file('identity_proof')->getClientOriginalName();
                    $this->request->file('identity_proof')->move(public_path('storage/'.$moduleName.'/'),$fileName);
                    $identity_proof = 'storage/'.$moduleName.'/'.$fileName;


                }

                if ($this->request->hasFile('address_proof')) {

                    $fileName = 'address_proof'.$this->request->file('address_proof')->getClientOriginalName();
                    $this->request->file('address_proof')->move(public_path('storage/'.$moduleName.'/'),$fileName);
                    $address_proof = 'storage/'.$moduleName.'/'.$fileName;
                    $this->recordModel->address_proof = $address_proof;
                }

                $user = Client::create([
                    'first_name' => $this->request->get('first_name'),
                    'email' => $this->request->get('email'),
                    'password' => $this->request->get('password'),
                    'mobile_no' => $this->request->get('phoneNumber'),
                    'country_name' => $this->request->get('country_name'),
                    'created_date' => $todayDate,
                    'address_proof' => $address_proof,
                    'identity_proof' => $identity_proof,
                ]);
            } catch (\Exception $e) {

                return redirect()->back()
                    ->withErrors(['error' => 'Client Created Error.'])
                    ->withInput();

            }
            $uuid = Str::uuid();

            try {
                // Generate a UUID and retrieve expiration time from config

                $expirationMinutes = config('app.account_active_expired');

                // Insert OTP data into the user_otps table
                DB::table('user_otps')->insert([
                    'otp_token' => $uuid, // Use the generated UUID here
                    'otp_type' => 'email',
                    'created_time' => Carbon::now(),
                    'expired_time' => Carbon::now()->addMinutes($expirationMinutes),
                    'client_id' => $user->id,
                ]);
            } catch (\Exception $e) {
                // If an error occurs during OTP insertion, delete the user
                $user->delete();
                return redirect()->back()
                    ->withErrors(['error' => 'User Token Created Error.'])
                    ->withInput();

            }


            $email = $this->request->get('email');
            try {

                $nameUrl = '/otp-mail/';
                $url = config('app.url') . $nameUrl . $uuid;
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
                Mail::send('email.accountactive', [
                    'url' => $url,
                    'companyName' => $companyName,
                    'contactusEmail' => $contactusEmail,
                    'faqContant' => $faqContant,
                    'buttonContant' => $buttonContant,
                    'year' =>  $currentYear,

                ], function ($message) use ($email) {
                    $message->to($email);
                    $message->subject('Account Activation');
                });

                // return response()->json(['status' => 'success', 'message' => 'Email sent successfully']);
            } catch (\Exception $e) {
                $user->delete();
                //return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
            $this->recordModel = $this->model;
            return redirect()->back()->with('success','Account Activation Mail was sent successfully');
        }

        // Store original data before applying new changes
        $originalData = $this->recordModel->getOriginal();

        $this->BeforeSave($originalData,$id);
        $this->set('id', $id);
        $this->AfterSave(); //This function will be called after create/update a record
        return redirect()->route('client.client',[$moduleName,'Show',$id])->with('success', 'Record Successfully Saved!');
    }

    protected function Edit(){

        $id = $this->getId();
        $moduleName = $this->getModuleName();
        $login_user = $this->getLoginUser();
        $view = $this->getView();
        $model = $this->model;
        $this->recordModel = $this->model;

        if($id) {
            $this->recordModel = $this->model->find($id);

        }
        $recordModel = $this->recordModel;

        if($id){
            $viewName = 'client.client.update';
        }else{
            $viewName = 'client.core.'.strtolower($view);
            if(file_exists(base_path().'/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
                $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
            }
        }


        return View($viewName, compact('recordModel','model','id','moduleName','view'));
    }

    protected function List(){


        $moduleName = $this->getModuleName();
        $view = $this->getView();
        $mode = $this->getMode();
        if($mode){
            return $this->$mode();
        }
        $recordModels = $this->model;
        $searchKeys = [];
        if(isset($_REQUEST['SearchKey'])){
            // dd($_REQUEST);
            foreach ($recordModels->fields as $key => $item){
                foreach ($item['fields'] as $index => $data){
                    foreach($_REQUEST['SearchKey'] as $fieldName => $value){
                        if ($value != ''){
                            if ($index == $fieldName){
                                if ($data['type'] == 'reference' || $data['type'] == 'seller_reference'){
                                    // dd($data['link_table'],$data['reference_entityfield']);
                                    $referenceFields = explode(',', $data['reference_entityfield']); // Split fields by comma

                                    $query = DB::table($data['link_table']); // Start building the query

                                    foreach ($referenceFields as $field) {
                                        $query->orWhere($field, 'LIKE', '%' . $value . '%'); // Add OR WHERE clause for each field
                                    }
                                    $Iddatas = $query->get(); // Execute the query
                                    
                                    $recordModels = $recordModels->whereIn($fieldName, $Iddatas->pluck('id'));
                                    //dd($recordModels);
                                    $searchKeys[$fieldName] = $value;
                                }else{
                                    $recordModels = $recordModels->where($fieldName, 'LIKE','%'.$value.'%');
                                    $searchKeys[$fieldName] = $value;
                                }
                            }
                        }
                        // dd($recordModels);
                    }
                }
            }
        }

        if($this->request->has('document_request')){
            if($this->request->get('document_request') == 'queue'){
                $recordModels = $recordModels->where('kyc_approve_status',0)->orderBy('created_date', 'asc');
            }

        }

        if(property_exists($recordModels, 'orderColumn')){
            $recordModels = $recordModels->orderBy($this->model->orderColumn, $this->model->orderType);
        }

        $recordModels = $recordModels->paginate($this->getPagination());
        $model = $this->model;
        $viewName = 'client.core.'.strtolower($view);
        if(file_exists(base_path() . '/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModels','model','moduleName','view','searchKeys'));
    }

    protected function  password_reset(){
        $id = $this->getId();

        $moduleName = $this->getModuleName();
        $view = $this->getView();
        $model = $this->model;
        $this->recordModel = $this->model->find($id);

        $this->request->validate([
            'old_password' => 'required|string',
            'new_password' => [
                'required',
                'string',
                'min:8', // minimum 8 characters
                'regex:/[A-Z]/', // must contain uppercase
                'regex:/[a-z]/', // must contain lowercase
                'regex:/[0-9]/', // must contain number
                'confirmed' // matches new_password_confirmation
            ],
        ], [
            'new_password.min' => 'Password must be at least 8 characters.',
            'new_password.regex' => 'Password must contain uppercase, lowercase, and a number.',
            'new_password.confirmed' => 'Passwords do not match.',
        ]);

        $newPassword = bcrypt($this->request->get('new_password'));
        $this->recordModel->password = $newPassword;
        $this->recordModel->save();

        return redirect()->route('client.client',[$moduleName,'Show',$id])->with('success', 'Password Successfully Saved!');

    }

    protected function Show(){

        $moduleName = $this->getModuleName();

        $view = $this->getView();
        $mode = $this->getMode();
        $model = $this->model;
        if($mode){
            return $this->$mode();
        }
        $id = $this->getId();

        $this->recordModel = $this->model->find($id);
        $recordModel = $this->recordModel;
        $loginUser = $this->getLoginUser();

        $viewName = 'client.core.'.strtolower($view);
        if(file_exists(base_path().'/resources/views/client/'.strtolower($moduleName).'/'.strtolower($view).'.blade.php')){
            $viewName = 'client.'.strtolower($moduleName).'.'.strtolower($view);
        }
        return View($viewName, compact('recordModel','model','id','moduleName','view'));
    }


}
