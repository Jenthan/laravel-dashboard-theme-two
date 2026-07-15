@extends('client.layouts.layout')
@section('include-css')
    @parent
    <style>
        .file-preview {
            position: relative;
            width: 100%;
            height: 208px;
            border: 2px dashed #ddd;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .file-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .file-preview i {
            font-size: 2em;
            color: #999;
        }

        .file-preview p {
            color: #333;
        }

        .file-preview.hidden {
            display: none;
        }

        .select-image, .select-pdf {
            margin-top: 10px;
        }

    </style>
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

        {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'Save',$id],'files'=>true)) }}

            <div class="col-xl-12">
                <div class="card">


                    <div class="card-body">
                        <h4 class="card-title">KYC </h4>
                        <p class="card-title-desc">Client Profile Details</p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($message = Session::get('success'))
                            <div class="alert alert-success alert-block">
                                <button type="button" class="close" data-dismiss="alert">×</button>
                                <strong>{{ $message }}</strong>
                            </div>
                        @endif

                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#myinfo" role="tab">
                                    <span class="d-block d-sm-none"><i class="mdi mdi-book-information-variant"></i></span>
                                    <span class="d-none d-sm-block">My Info</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#address" role="tab">
                                    <span class="d-block d-sm-none"><i class="fas fa-address-book"></i></span>
                                    <span class="d-none d-sm-block">Address Info</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#document" role="tab">
                                    <span class="d-block d-sm-none"><i class="mdi mdi-file-document"></i></span>
                                    <span class="d-none d-sm-block">Documents</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#sourceoffund" role="tab">
                                    <span class="d-block d-sm-none"><i class="ri-funds-fill"></i></span>
                                    <span class="d-none d-sm-block">Source of Funds</span>
                                </a>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content p-3 text-muted">
                            <!--- My Info --->
                            <div class="tab-pane active" id="myinfo" role="tabpane1">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3 position-relative">
                                                        <label for="validationTooltip01" class="form-label">First name</label>
                                                        <input type="text" class="form-control kyc-field" id="validationTooltip01" @if($recordModel->kyc_approve_status == 1) disabled @endif
                                                               placeholder="First name" value="{{ old('first_name', $recordModel->first_name ?? '') }}"  name="first_name">
                                                        @if ($errors->has('first_name'))
                                                            <span class="invalid-feedback">
                                                              <strong>{{ $errors->first('first_name') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3 position-relative">
                                                        <label for="validationTooltip02" class="form-label">Last name</label>
                                                        <input type="text" class="form-control kyc-field" id="validationTooltip02"
                                                               placeholder="Last name" value="{{ old('last_name', $recordModel->last_name ?? '') }}"  name="last_name">
                                                        @if ($errors->has('last_name'))
                                                            <span class="invalid-feedback">
                                                              <strong>{{ $errors->first('last_name') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3 position-relative">
                                                        <label for="validationTooltip03" class="form-label">Date Of Birth</label>
                                                        <input type="date" class="form-control kyc-field" id="validationTooltip03"
                                                               placeholder="Date of Birth" name="dob" value="{{ old('date_of_birth', $recordModel->date_of_birth ?? '') }}">
                                                        @if ($errors->has('dob'))
                                                            <span class="invalid-feedback">
                                                              <strong>{{ $errors->first('dob') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="validationCustom03" class="form-label">Gender</label>
                                                        <select class="form-select select-search" id="gender"  name="gender">
                                                            @php
                                                                $genders = get_gender();
                                                            @endphp
                                                            @if(count($genders) > 0)
                                                                @foreach($genders as $key => $unit)
                                                                    <option value="{{ $key }}"
                                                                        {{ old('gender', $recordModel->gender ?? '') == $key ? 'selected' : '' }}>
                                                                        {{ $unit }}
                                                                    </option>

                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @if ($errors->has('gender'))
                                                            <span class="invalid-feedback">
                                                              <strong>{{ $errors->first('gender') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end card -->
                                </div>
                            </div>
                            <!--- Address Info --->
                            <div class="tab-pane" id="address" role="tabpane2">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip01" class="form-label">Address</label>
                                                            <input type="textarea" class="form-control kyc-field" id="validationTooltip01"
                                                                   placeholder="address" value="{{ old('address', $recordModel->address ?? '') }}"  name="address">
                                                            @if ($errors->has('address'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('address') }}</strong>
                                                                </span>
                                                            @endif

                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip02" class="form-label">Postal Code</label>
                                                            <input type="text" class="form-control kyc-field" id="validationTooltip02"
                                                                   placeholder="Postal Code" value="{{ old('address', $recordModel->postal_code ?? '') }}" name="postal_code" >
                                                            @if ($errors->has('postal_code'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('postal_code') }}</strong>
                                                                </span>
                                                            @endif

                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="validationCustom03" class="form-label">Country of Residance</label>
                                                            <select class="form-select select-search" id="country_name"  name="country_name">
                                                                @php
                                                                    $countries = getCountryList();
                                                                @endphp
                                                                @if(count($countries) > 0)
                                                                    @foreach($countries as $key => $unit)
                                                                        <option value="{{ $unit }}"
                                                                            {{ old('country_name', $recordModel->country_name ?? '') == $unit ? 'selected' : '' }}>
                                                                            {{ $unit }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                    <!-- end card -->
                                </div>
                            </div>
                            <!---  Documents --->
                            <div class="tab-pane" id="document" role="tabpane3">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <h4 class="card-title">Proof of Identification</h4>
                                                <p class="card-title-desc">Please upload an image or PDF. Accepted file types: .jpg, .jpeg, .png, .pdf.</p>

                                                <!-- File input -->
                                                <input type="file" class="proof-identification select-file" name="identity_proof" hidden>

                                                <!-- File preview area -->
                                                <div class="file-preview img-area" data-type="file" id="identification-preview">
                                                    <!-- Initial Preview: Show if file exists -->
                                                    @if(!empty($recordModel->identity_proof)) <!-- Adjust according to your model's field name -->
                                                    @if(pathinfo($recordModel->identity_proof, PATHINFO_EXTENSION) === 'pdf')
                                                        <embed src="{{ asset($recordModel->identity_proof) }}" type="application/pdf" width="100%" height="200px" />
                                                    @else
                                                        <img src="{{ asset($recordModel->identity_proof) }}" alt="Proof of Identification" width="100%" height="200px">
                                                    @endif
                                                    @else
                                                        <!-- Default Icon -->
                                                        <i class="bx bxs-cloud-upload icon"></i>
                                                    @endif
                                                </div>

                                                <!-- Upload button -->
                                                <button class="select-image btn save-button waves-effect waves-light" onclick="$('.proof-identification').click(); return false;">
                                                    <i class="ri-upload-line align-middle me-2"></i> Upload File
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Similar structure for Proof of Residence -->
                                    <div class="col-xl-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <h4 class="card-title">Proof of Residence</h4>
                                                <p class="card-title-desc">Please upload an image or PDF. Accepted file types: .jpg, .jpeg, .png, .pdf.</p>

                                                <!-- File input -->
                                                <input type="file" class="proof-residence select-file" name="address_proof" hidden>

                                                <!-- File preview area -->
                                                <div class="file-preview pdf-area" data-type="file" id="residence-preview">
                                                    @if(!empty($recordModel->address_proof)) <!-- Adjust according to your model's field name -->
                                                    @if(pathinfo($recordModel->address_proof, PATHINFO_EXTENSION) === 'pdf')
                                                        <embed src="{{ asset($recordModel->address_proof) }}" type="application/pdf" width="100%" height="200px" />
                                                    @else
                                                        <img src="{{ asset($recordModel->address_proof) }}" alt="Proof of Residence" width="100%" height="200px">
                                                    @endif
                                                    @else
                                                        <!-- Default Icon -->
                                                        <i class="bx bxs-cloud-upload icon"></i>
                                                    @endif
                                                </div>

                                                <!-- Upload button -->
                                                <button class="select-image btn save-button waves-effect waves-light" onclick="$('.proof-residence').click(); return false;">
                                                    <i class="ri-upload-line align-middle me-2"></i> Upload File
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--- Source of Funds --->
                            <div class="tab-pane" id="sourceoffund" role="tabpane4">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <form class="needs-validation" novalidate>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="validationCustom03" class="form-label">Employement Status</label>
                                                            <select class="form-select select-search" id="employment_status" name="employment_status">
                                                                @php
                                                                    $employment_statuses = get_employment_status();
                                                                @endphp
                                                                @if(count($employment_statuses) > 0)
                                                                    @foreach($employment_statuses as $key => $unit)
                                                                        <option value="{{ $key }}"
                                                                            {{ old('employment_status', $recordModel->employment_status ?? '') == $key ? 'selected' : '' }}>
                                                                            {{ $unit }}
                                                                        </option>

                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            @if ($errors->has('employment_status'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('employment_status') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 emp_status">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip02" class="form-label">Company Name</label>
                                                            <input type="text" class="form-control kyc-field" id="validationTooltip02" name="company_name"
                                                                   placeholder="Company name" value="{{ old('company_name', $recordModel->company_name ?? '') }}">
                                                            @if ($errors->has('company_name'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('company_name') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 emp_status">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip03" class="form-label">Position</label>
                                                            <input type="text" class="form-control kyc-field" id="validationTooltip03"
                                                                   placeholder="Position" name="position" value="{{ old('position', $recordModel->position ?? '') }}">
                                                            @if ($errors->has('position'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('position') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 emp_status">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationCustom03" class="form-label">Industry</label>
                                                            <select class="form-select select-search" id="industry" name="industry">
                                                                @php
                                                                    $industries = get_industry();
                                                                @endphp
                                                                @if(count($industries) > 0)
                                                                    @foreach($industries as $key => $unit)
                                                                        <option value="{{ $key }}"
                                                                            {{ old('industry', $recordModel->industry ?? '') == $key ? 'selected' : '' }}>
                                                                            {{ $unit }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            @if ($errors->has('industry'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('industry') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 ">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationCustom03" class="form-label">KYC Status</label>
                                                            <select class="form-select select-search" id="kyc_approve_status" name="kyc_approve_status">
                                                                <option value="0" {{ old('kyc_approve_status', $recordModel->kyc_approve_status ?? '') == 0 ? 'selected' : '' }}>
                                                                    Unapproved
                                                                </option>
                                                                <option value="1" {{ old('kyc_approve_status', $recordModel->kyc_approve_status ?? '') == 1 ? 'selected' : '' }}>
                                                                    Approved
                                                                </option>
                                                            </select>
                                                            @if ($errors->has('kyc_approve_status'))
                                                                <span class="invalid-feedback">
                                                                  <strong>{{ $errors->first('kyc_approve_status') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        @if($recordModel->kyc_approve_status == 0)
                                            <div class="card-footer">
                                                <div class="text-end">
                                                    <button type="submit" class="btn save-button">Save</button>
                                                    <a href="javascript:void(0);" onclick="history.back()" class="btn btn-danger flex">Cancel</a>
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                    <!-- end card -->
                                </div>
                            </div>
                        </div>

                        @if($recordModel->kyc_approve_status == 1)
                            <div class="alert alert-success alert-dismissible fade show" role="alert" style="width: max-content; height: 61px; font-size: 22px;">
                                <i class="mdi mdi-check-all me-2"></i>
                                KYC Profile Approved
                            </div>
                        @endif


                    </div>

                </div>
            </div>


        </form>
    </div>
@stop
