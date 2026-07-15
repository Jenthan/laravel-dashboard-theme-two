<?php

namespace App\Http\Controllers\Backend\Commonsetting;

use App\Http\Controllers\Backend\Core\CoreController as CoreController;

use App\Models\User as PerantUser;
use App\Traits\CaptureIpTrait;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use jeremykenedy\LaravelRoles\Models\Role;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Backend\User;

class CommonsettingController extends CoreController
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function Sitesettings()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

       //  dd($this->request->all());
         $validatedData = $this->request->validate([
            'site_name' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'address' => 'required',
            'application_url' => 'required', // Ensures this is a valid URL
            'contactphone' => 'required|numeric|digits_between:10,15',
            'contact_name' => 'required|string|max:255',
            'favicon' => [
                'image', // Ensures it's an image file
                'mimes:png,ico', // Limits allowed file types to PNG and ICO
                function ($attribute, $value, $fail) {
                    // Check dimensions of the favicon
                    $image = getimagesize($value->getRealPath());
                    $width = $image[0];
                    $height = $image[1];
                    if (!($width === 64 && $height === 64 || $width === 32 && $height === 32)) {
                        $fail('The ' . $attribute . ' must have dimensions of 64x64 or 32x32 pixels.');
                    }
                },
            ],
            'logo' => 'image|mimes:jpg,jpeg,png|max:2048',
        ], [
            // General validation messages
            'site_name.required' => 'The company name field is required.',
            'site_name.string' => 'The company name must be a valid string.',
            'site_name.max' => 'The company name may not exceed 255 characters.',
            'contact_email.required' => 'The contact email field is required.',
            'contact_email.email' => 'The contact email must be a valid email address.',
            'address.required' => 'The address field is required.',
            'application_url.required' => 'The application URL field is required.',
           // 'application_url.url' => 'The application URL must be a valid URL.', // Added custom error message
            'contactphone.required' => 'The phone number field is required.',
            'contactphone.numeric' => 'The phone number must be a valid number.',
            'contactphone.digits_between' => 'The phone number must be between 10 and 15 digits.',
            'contact_name.required' => 'The contact name field is required.',
            'contact_name.string' => 'The contact name must be a valid string.',
            'contact_name.max' => 'The contact name may not exceed 255 characters.',
        
            // Favicon-specific messages
           // 'favicon.required' => 'The favicon field is required.',
            'favicon.image' => 'The favicon must be an image.',
            'favicon.mimes' => 'The favicon must be a file of type PNG or ICO.',
        
            // Logo-specific messages
            'logo.image' => 'The logo must be an image.',
            'logo.mimes' => 'The logo must be a file of type JPG, JPEG, or PNG.',
            'logo.max' => 'The logo size must not exceed 2MB.',
        ]);
        $faviconPath = null;
        $logoPath = null;

        $oldData = [
            'COMPANY_NAME' => env('COMPANY_NAME'),
            'CONTACTUS_EMAIL' => env('CONTACTUS_EMAIL'),
            'ADMIN_ADDRESS' => env('ADMIN_ADDRESS'),
            'APP_URL' => env('APP_URL'),
            'ADMIN_CONTACT_PHONE' => env('ADMIN_CONTACT_PHONE'),
            'ADMIN_CONTACT_NAME' => env('ADMIN_CONTACT_NAME'),
            'FAVICON_PATH' => env('FAVICON_PATH'),
            'LOGO_PATH' => env('LOGO_PATH'),
        ];

        $envData = [
            'COMPANY_NAME' => $validatedData['site_name'],
            'CONTACTUS_EMAIL' => $validatedData['contact_email'],
            'ADMIN_ADDRESS' => $validatedData['address'],
            'APP_URL' => $validatedData['application_url'],
            'ADMIN_CONTACT_PHONE' => $validatedData['contactphone'],
            'ADMIN_CONTACT_NAME' => $validatedData['contact_name'],
        ];
        
        if ($this->request->hasFile('favicon')) {
            // Define the directory path
            $directoryPath = public_path('storage/' . $this->getModuleName() . '/');
        
            // Find and remove existing `_logo_` files
            $existingLogoFiles = glob($directoryPath . '*_favicon_*');
            foreach ($existingLogoFiles as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            $fileName = time() . '_favicon_'. '.' . $this->get('favicon')->getClientOriginalExtension();
            $this->get('favicon')->move(public_path('storage/' . $this->getModuleName() . '/'), $fileName);
        
            // Save the new logo file
          //  $fileName = time() . '_favicon_' . $this->request->file('favicon')->getClientOriginalExtension();
          //  $this->request->file('logo')->move($directoryPath, $fileName);
        
            // Define the new logo path
            $faviconPath = 'storage/' . $this->getModuleName() . '/' . $fileName;
            $envData['FAVICON_PATH'] = $faviconPath;
        }
        
        
        if ($this->request->hasFile('logo')) {
            // Define the directory path
            $directoryPath = public_path('storage/' . $this->getModuleName() . '/');
        
            // Find and remove existing `_logo_` files
            $existingLogoFiles = glob($directoryPath . '*_logo_*');
            foreach ($existingLogoFiles as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        
            // Save the new logo file
            $fileNameLogo = time() . '_logo_'. '.' . $this->get('logo')->getClientOriginalExtension();
            $this->get('logo')->move(public_path('storage/' . $this->getModuleName() . '/'), $fileNameLogo);
        
            // Define the new logo path
            $logoPath = 'storage/' . $this->getModuleName() . '/' . $fileNameLogo;
            $envData['LOGO_PATH'] = $logoPath;
            
        }
        
        $this->updateEnvAndRefreshConfig($envData);

        $changedValues = [];
        foreach ($envData as $key => $newValue) {
            $oldValue = $oldData[$key] ?? null;
            if ($oldValue !== $newValue) {
                if($oldValue == null){
                    continue;
                }else{
                    $changedValues[$key] = [
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                    ];
                }
                
            }
        }

        $this->BeforeSave($changedValues,'.env_updated');
        return redirect()->route('backend.backend',[$moduleName,'List'])->with('success', 'Site Setting Records Successfully Updated !');
    }

    protected function Generalsetting()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

        //  dd($this->request->all());
        $validatedData = $this->request->validate([
            'initial_login_id' => 'required|numeric', // Add the 'numeric' rule here
            'final_login_id' => 'required|numeric',   // Add the 'numeric' rule here
        ], [
            // General validation messages
            'initial_login_id.required' => 'The Login Id initial number is required.',
            'initial_login_id.numeric' => 'The Login Id initial number must be a number.',
            
            'final_login_id.required' => 'The Login Id final number is required.',
            'final_login_id.numeric' => 'The Login Id final number must be a number.',
        ]);
        

        $oldData = [
            'LOGIN_ID_START' => env('LOGIN_ID_START'),
            'LOGIN_ID_END' => env('LOGIN_ID_END'),
        ];

        $envData = [
            'LOGIN_ID_START' => $validatedData['initial_login_id'],
            'LOGIN_ID_END' => $validatedData['final_login_id'],
        ];
        
        
        $this->updateEnvAndRefreshConfig($envData);

        $changedValues = [];
        foreach ($envData as $key => $newValue) {
            $oldValue = $oldData[$key] ?? null;
            if ($oldValue !== $newValue) {
                if($oldValue == null){
                    continue;
                }else{
                    $changedValues[$key] = [
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                    ];
                }
                
            }
        }

        $this->BeforeSave($changedValues,'.env_updated');
        return redirect()->route('backend.backend',[$moduleName,'List'])->with('success', 'General Settings Records Successfully Updated !');
    }

    protected function Colorsetting()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

        //  dd($this->request->all());
        $validatedData = $this->request->validate([
            'submit_button_color' => 'required', // Add the 'numeric' rule here
            'submit_button_text_color' => 'required',   // Add the 'numeric' rule here
        ], [
            // General validation messages
            'submit_button_color.required' => 'The submit button Color is required.',
            
            
            'submit_button_text_color.required' => 'The submit button Color is required.',
            
        ]);
        

        $oldData = [
            'SUBMIT_BUTTON_COLOR' => env('SUBMIT_BUTTON_COLOR'),
            'SUBMIT_BUTTON_TEXT_COLOR' => env('SUBMIT_BUTTON_TEXT_COLOR'),
        ];

        $envData = [
            'SUBMIT_BUTTON_COLOR' => $validatedData['submit_button_color'],
            'SUBMIT_BUTTON_TEXT_COLOR' => $validatedData['submit_button_text_color'],
        ];
        
        
        $this->updateEnvAndRefreshConfig($envData);

        $changedValues = [];
        foreach ($envData as $key => $newValue) {
            $oldValue = $oldData[$key] ?? null;
            if ($oldValue !== $newValue) {
                if($oldValue == null){
                    continue;
                }else{
                    $changedValues[$key] = [
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                    ];
                }
                
            }
        }

        $this->BeforeSave($changedValues,'.env_updated');
        return redirect()->route('backend.backend',[$moduleName,'List'])->with('success', 'General Settings Records Successfully Updated !');
    }

    // SMTP Settings
    protected function smtpsetting()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

       //  dd($this->request->all());
         $validatedData = $this->request->validate([
            'mail_mailer' => 'required',
            'mail_host' => 'required',
            'mail_port' => 'required',
            'mail_user_name' => 'required',
            'mail_password' => 'required|string',
            'mail_encryption' => 'required',
            'mail_address' => 'required|email',
            'mail_name' => 'required|string|max:255',

        ], [
            // General validation messages
            'mail_mailer.required' => 'The mailer field is required.',
            'mail_host.required' => 'The mail host field is required.',
            'mail_port.port' => 'The mail port must be valid.',
            'mail_user_name.required' => 'The mail username field is required.',
            'mail_password.required' => 'The mail password field is required.',
            'mail_encryption.required' => 'The mail encryption field is required.',
            'mail_address.required' => 'The mail address field is required.',
            'mail_name.required' => 'The mail name field is required.',
        ]);
        
        $oldData = [
            'MAIL_MAILER' => env('MAIL_MAILER'),
            'MAIL_HOST' => env('MAIL_HOST'),
            'MAIL_PORT' => env('MAIL_PORT'),
            'MAIL_USERNAME' => env('MAIL_USERNAME'),
            'MAIL_PASSWORD' => env('MAIL_PASSWORD'),
            'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
            'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS'),
            'MAIL_FROM_NAME' => env('MAIL_FROM_NAME'),
        ];

        $envData = [
            'MAIL_MAILER' => $validatedData['mail_mailer'],
            'MAIL_HOST' => $validatedData['mail_host'],
            'MAIL_PORT' => $validatedData['mail_port'],
            'MAIL_USERNAME' => $validatedData['mail_user_name'],
            'MAIL_PASSWORD' => $validatedData['mail_password'],
            'MAIL_ENCRYPTION' => $validatedData['mail_encryption'],
            'MAIL_FROM_ADDRESS' => $validatedData['mail_address'],
            'MAIL_FROM_NAME' => $validatedData['mail_name'],
        ];


        $this->updateEnvAndRefreshConfig($envData);

        $changedValues = [];
        foreach ($envData as $key => $newValue) {
            $oldValue = $oldData[$key] ?? null;
            if ($oldValue !== $newValue) {
                if($oldValue == null){
                    continue;
                }else{
                    $changedValues[$key] = [
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                    ];
                }
                
            }
        }

        $this->BeforeSave($changedValues,'.env_updated');
        return redirect()->route('backend.backend',[$moduleName,'List'])->with('success', 'SMTP Settings Records Successfully Updated !');
    }

    // SMTP Settings Secondary
    protected function smtpsetting_sec()
    {
        $moduleName = $this->getModuleName();
        $id = $this->getId();
        $now =  date('Y-m-d H:i:s');

       //  dd($this->request->all());
         $validatedData = $this->request->validate([
            'mail_mailer_sec' => 'required|string',
            'mail_host_sec' => 'required',
            'mail_port_sec' => 'required',
            'mail_user_name_sec' => 'required',
            'mail_password_sec' => 'required|string',
            'mail_encryption_sec' => 'required',
            'mail_address_sec' => 'required',
            'mail_name_sec' => 'required',

        ], [
            // General validation messages
            'mail_mailer_sec.required' => 'The mailer field is required.',
            'mail_host_sec.required' => 'The mail host field is required.',
            'mail_port_sec.port' => 'The mail port must be valid.',
            'mail_user_name_sec.required' => 'The mail username field is required.',
            'mail_password_sec.required' => 'The mail password field is required.',
            'mail_encryption_sec.required' => 'The mail encryption field is required.',
            'mail_address_sec.required' => 'The mail address field is required.',
            'mail_name_sec.required' => 'The mail name field is required.',
        ]);
        
        $oldData = [
            'MAIL_MAILER_SEC' => env('MAIL_MAILER_SEC'),
            'MAIL_HOST_SEC' => env('MAIL_HOST_SEC'),
            'MAIL_PORT_SEC' => env('MAIL_PORT_SEC'),
            'MAIL_USERNAME_SEC' => env('MAIL_USERNAME_SEC'),
            'MAIL_PASSWORD_SEC' => env('MAIL_PASSWORD_SEC'),
            'MAIL_ENCRYPTION_SEC' => env('MAIL_ENCRYPTION_SEC'),
            'MAIL_FROM_ADDRESS_SEC' => env('MAIL_FROM_ADDRESS_SEC'),
            'MAIL_FROM_NAME_SEC' => env('MAIL_FROM_NAME_SEC'),
        ];

        $envData = [
            'MAIL_MAILER_SEC' => $validatedData['mail_mailer_sec'],
            'MAIL_HOST_SEC' => $validatedData['mail_host_sec'],
            'MAIL_PORT_SEC' => $validatedData['mail_port_sec'],
            'MAIL_USERNAME_SEC' => $validatedData['mail_user_name_sec'],
            'MAIL_PASSWORD_SEC' => $validatedData['mail_password_sec'],
            'MAIL_ENCRYPTION_SEC' => $validatedData['mail_encryption_sec'],
            'MAIL_FROM_ADDRESS_SEC' => $validatedData['mail_address_sec'],
            'MAIL_FROM_NAME_SEC' => $validatedData['mail_name_sec'],
        ];


        $this->updateEnvAndRefreshConfig($envData);

        $changedValues = [];
        foreach ($envData as $key => $newValue) {
            $oldValue = $oldData[$key] ?? null;
            if ($oldValue !== $newValue) {
                if($oldValue == null){
                    continue;
                }else{
                    $changedValues[$key] = [
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                    ];
                }
                
            }
        }

        $this->BeforeSave($changedValues,'.env_updated');
        return redirect()->route('backend.backend',[$moduleName,'List'])->with('success', 'Secondary SMTP Settings Records Successfully Updated !');
    }
    
}
