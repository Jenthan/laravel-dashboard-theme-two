@extends('backend.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }} | {{$moduleName}} | {{$view}}
@stop

@section('content')

    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">
                        @if(property_exists($model, 'moduleLabel'))
                            {{$model->moduleLabel}}
                        @else
                            {{$moduleName}}
                        @endif
                        List
                    </h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">{{ $moduleName }}</a></li>
                            <li class="breadcrumb-item active">{{$view}}</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">

            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                        <h4 class="card-title">Common Settings </h4>

                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#sitesetting" role="tab">
                                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                    <span class="d-none d-sm-block">Site Settings</span> 
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#smtpsetting" role="tab">
                                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                    <span class="d-none d-sm-block">SMTP Settings</span> 
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#smtpsetting_sec" role="tab">
                                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                    <span class="d-none d-sm-block">SMTP Settings Secondary</span> 
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#gensetting" role="tab">
                                    <span class="d-block d-sm-none"><i class="far fa-envelope"></i></span>
                                    <span class="d-none d-sm-block">General Settings</span>   
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#colorsetting" role="tab">
                                    <span class="d-block d-sm-none"><i class="fas fa-cog"></i></span>
                                    <span class="d-none d-sm-block">Color Settings</span>    
                                </a>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content p-3 text-muted">
                            <!-- Site settings -->
                            <div class="tab-pane active" id="sitesetting" role="tabpanel">                       
                                {{ Form::open(array('class' => 'needs-validation','novalidate' => '','method'=>'post','route' => ['backend.backend', $moduleName,'Sitesettings'],'files'=>true)) }}
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="site_name" class="form-label">Site Name / Company Name <span class="text-danger">*</span></label>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="sitename" 
                                                name="site_name" 
                                                placeholder="" 
                                                value="{{ old('site_name', env('COMPANY_NAME')) }}" 
                                                required
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label for="application_url" class="form-label">Application URL / Domain <span class="text-danger">*</span></label>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="applicationurl" 
                                                name="application_url" 
                                                placeholder="" 
                                                value="{{ old('application_url', env('APP_URL')) }}" 
                                                required
                                            >
                                        </div>
                                    </div>
                                   
                                    

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="contact_name" class="form-label">Contact Name <span class="text-danger">*</span></label>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="contactname" 
                                                name="contact_name" 
                                                placeholder="" 
                                                value="{{ old('contact_name', env('ADMIN_CONTACT_NAME')) }}" 
                                                required
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label for="contact_phone" class="form-label">Contact Phone <span class="text-danger">*</span></label>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="contactphone" 
                                                name="contactphone" 
                                                placeholder="" 
                                                value="{{ old('contactphone', env('ADMIN_CONTACT_PHONE')) }}" 
                                                required
                                            >
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="contact_email" class="form-label">Contact Email <span class="text-danger">*</span></label>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="contact_email" 
                                                name="contact_email" 
                                                placeholder="" 
                                                value="{{ old('contact_email', env('CONTACTUS_EMAIL')) }}" 
                                                required
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                            <textarea 
                                                required 
                                                class="form-control" 
                                                rows="5" 
                                                id="address" 
                                                name="address"
                                            >{{ old('address', env('ADMIN_ADDRESS')) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="favicon" class="form-label">Favicon</label>
                                            <div class="custom-file">
                                                <input 
                                                    class="form-control custom-file-input" 
                                                    name="favicon" 
                                                    type="file"
                                                >
                                            </div>
                                            <div class="mt-2">
                                                <img 
                                                    alt="Favicon" 
                                                    class="rounded" 
                                                    width="185" 
                                                    src="{{ asset(env('FAVICON_PATH')) }}" 
                                                >
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="logo" class="form-label">Logo</label>
                                            <div class="custom-file">
                                                <input 
                                                    class="form-control custom-file-input" 
                                                    name="logo" 
                                                    type="file"
                                                >
                                            </div>
                                            <div class="mt-2">
                                                <img 
                                                    alt="Logo" 
                                                    class="rounded" 
                                                    width="185" 
                                                    src="{{ env('LOGO_PATH') }}" 
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="row mb-3" style="float:inline-end;">
                                        <div class="col align-self-end">
                                            <button type="submit" class="btn btn-info waves-effect waves-light">Update</button>
                                        </div>                                                
                                    </div>
                                </form>
                            </div>

                            <!-- SMTP Settings -->
                            <div class="tab-pane" id="smtpsetting" role="tabpanel">
                                {{ Form::open(array('class' => 'needs-validation','novalidate' => '','method'=>'post','route' => ['backend.backend', $moduleName,'smtpsetting'],'files'=>true)) }}
                                <form class="needs-validation" novalidate>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_mailer" class="form-label">Mailer <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailer" name="mail_mailer" placeholder="" value="{{ old('mail_mailer', env('MAIL_MAILER')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_host" class="form-label">Mail Host <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailhost" name="mail_host" placeholder="" value="{{ old('mail_host', env('MAIL_HOST')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_port" class="form-label">Mail Port <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="mailport" name="mail_port" placeholder="" value="{{ old('mail_port', env('MAIL_PORT')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_user_name" class="form-label">User Name <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailusername" name="mail_user_name" placeholder="" value="{{ old('mail_user_name', env('MAIL_USERNAME')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_password" class="form-label">Mail Password <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailpassword" name="mail_password" placeholder="" value="{{ old('mail_password', env('MAIL_PASSWORD')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_encryption" class="form-label">Mail Encryption <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailencryption" name="mail_encryption" placeholder="" value="{{ old('mail_encryption', env('MAIL_ENCRYPTION')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_address" class="form-label">Mail From Address <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="mailaddress" name="mail_address" placeholder="" value="{{ old('mail_address', env('MAIL_FROM_ADDRESS')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_name" class="form-label">Mail From Name <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailname" name="mail_name" placeholder="" value="{{ old('mail_name', env('MAIL_FROM_NAME')) }}" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3" style="float:inline-end;">
                                        <div class="col align-self-end">
                                            <button type="submit" class="btn btn-info waves-effect waves-light">Update</button>
                                        </div>                                                
                                    </div>
                                </form>                                
                            </div>

                            <!-- SMTP Settings Secondary-->
                            <div class="tab-pane" id="smtpsetting_sec" role="tabpanel">
                                {{ Form::open(array('class' => 'needs-validation','novalidate' => '','method'=>'post','route' => ['backend.backend', $moduleName,'smtpsetting_sec'],'files'=>true)) }}
                                <form class="needs-validation" novalidate>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_mailer_sec" class="form-label">Mailer <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mailer" name="mail_mailer_sec" placeholder="" value="{{ old('mail_mailer_sec', env('MAIL_MAILER_SEC')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_host_sec" class="form-label">Mail Host <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mail_host_sec" name="mail_host_sec" placeholder="" value="{{ old('mail_host_sec', env('MAIL_HOST_SEC')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_port_sec" class="form-label">Mail Port <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="mail_port_sec" name="mail_port_sec" placeholder="" value="{{ old('mail_port_sec', env('MAIL_PORT_SEC')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_user_name_sec" class="form-label">User Name <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mail_user_name_sec" name="mail_user_name_sec" placeholder="" value="{{ old('mail_user_name_sec', env('MAIL_USERNAME_SEC')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_password_sec" class="form-label">Mail Password <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mail_password_sec" name="mail_password_sec" placeholder="" value="{{ old('mail_password_sec', env('MAIL_PASSWORD_SEC')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_encryption_sec" class="form-label">Mail Encryption <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mail_encryption_sec" name="mail_encryption_sec" placeholder="" value="{{ old('mail_encryption_sec', env('MAIL_ENCRYPTION_SEC')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="mail_address_sec" class="form-label">Mail From Address <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="mail_address_sec" name="mail_address_sec" placeholder="" value="{{ old('mail_address_sec', env('MAIL_FROM_ADDRESS_SEC')) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="mail_name_sec" class="form-label">Mail From Name <span _ngcontent-jfa-c5="" class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mail_name_sec" name="mail_name_sec" placeholder="" value="{{ old('mail_name_sec', env('MAIL_FROM_NAME_SEC')) }}" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3" style="float:inline-end;">
                                        <div class="col align-self-end">
                                            <button type="submit" class="btn btn-info waves-effect waves-light">Update</button>
                                        </div>                                                
                                    </div>
                                </form>                                
                            </div>
                            
                            <!-- General Settings -->
                            <div class="tab-pane" id="gensetting" role="tabpanel">
                                <div class="tab-pane" id="smtpsetting" role="tabpanel">
                                    {{ Form::open(array('class' => 'needs-validation','novalidate' => '','method'=>'post','route' => ['backend.backend', $moduleName,'Generalsetting'],'files'=>true)) }}
                                      
                                        <div class="row">
                                            <label _ngcontent-yuj-c5="">Allowed Serial Number <span _ngcontent-yuj-c5="" class="text-danger">*</span></label>
                                            <div class="col-md-4">
                                                <div class="mb-3 position-relative">
                                                    <label for="initial_login_id" class="form-label"></label>
                                                    <input type="text" class="form-control" id="initial_login_id" name="initial_login_id"
                                                        placeholder=""  value="{{ old('initial_login_id', env('LOGIN_ID_START')) }}" ><small _ngcontent-yuj-c5="">Ex : 100001</small>
                                                        <!--bindings={"ng-reflect-ng-if": "false"}-->
                                                </div>
                                            </div>
                                            <span _ngcontent-yuj-c5="" class="col-1 mt-4 text-center"> To </span>
                                            <div class="col-md-4">
                                                <div class="mb-3 position-relative">
                                                    <label for="final_login_id" class="form-label"></label>
                                                    <input type="text" class="form-control" id="final_login_id" name="final_login_id"
                                                        placeholder="" value="{{ old('final_login_id', env('LOGIN_ID_END')) }}" ><small _ngcontent-yuj-c5="">Ex : 100100</small><!--bindings={"ng-reflect-ng-if": "false"}-->
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->
                                        
                                        <div class="row mb-3" style="float:inline-end;">
                                            <div class="col align-self-end">
                                                <button type="submit" class="btn btn-info waves-effect waves-light">Update</button>
                                            </div>                                                
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Color Settings -->
                            <div class="tab-pane" id="colorsetting" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="card-title">Pick The Color</h4>

                                        {{ Form::open(array('class' => 'needs-validation','novalidate' => '','method'=>'post','route' => ['backend.backend', $moduleName,'Colorsetting'],'files'=>true)) }}
                                            <div class="mb-3 row">
                                                <div class="col-md-6">
                                                    <label for="submit_button_color" class="col-form-label">Submit button Color</label>
                                                    <input type="color" class="form-control" name="submit_button_color" id="submit_button_color" value="">                                                
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="submit_button_text_color" class="col-form-label">Submit button Text Color</label>
                                                    <input type="color" class="form-control" name="submit_button_text_color" id="submit_button_text_color" value="">
                                                    
                                                </div>
                                               
                                            </div>
                                           
                                            <div class="row mb-3" style="float:inline-end;">
                                                <div class="col align-self-end">
                                                    <button type="submit" class="btn btn-info waves-effect waves-light">Update</button>
                                                </div>                                                
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div><!-- end card-body -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div>
        <!-- end row -->
    </div>
@stop
@section('include-js')
    @parent

@stop