<?php

namespace App\Models\Backend;


use App\Models;

class Client extends Models\User
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->fields['user_information']['fields']['gender']['options'] = get_gender();
    }
    protected $table = 'clients';
    public bool $isBulkDelete = true;
    public bool $isBulkUprow = true;

    public $moduleLabel = 'Client';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $fillable = ['first_name','last_name','avatar', 'email', 'password', 'gender','date_of_birth','country_name','postal_code',
        'address','mobile_no','mobile_no2','identity_proof','address_proof','is_active','employment_status','company_name','position','industry',
       'created_date','kyc_approve_date','kyc_approve_status','is_active','email_activated'];

    public $listViewFields = [
        'user_information' => [
            'fields' => ['avatar','first_name', 'last_name', 'gender','mobile_no','country_name','is_active','kyc_approve_status'],
        ]
    ];


    public $fields = [
        'user_information' => array(
            'label' => 'User Details',
            'fields' => array(
                'avatar' => [
                    'label' => 'Profile Image',
                    'required' => false,
                    'sub_label' => '1:1 ratio - min 100x100 px',
                    'type' => 'customfile',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['mimes' => 'jpeg,png,jpg,webp', 'max' => '1024'],
                        //                'l_validation' => ['image'=>'','mimes'=>'jpeg,png,jpg,webp','max'=>'1024','
                        //                dimensions'=>'ratio=1/1,min_width=100'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'onchange' => 'readURL(this);', 'accept' => "image/*"],
                    'e_attributes' => ['class' => 'form-control', 'onchange' => 'readURL(this);', 'accept' => "image/*"]
                ],
                'first_name' => array(
                    'label' => 'First Name',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'last_name' => array(
                    'label' => 'Last Name',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255"]
                ),
                'email' => array(
                    'label' => 'User Name',
                    'required' => true,
                    'type' => 'email',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => '', 'unique'=>'clients,email'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'autocomplete' => 'off', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'autocomplete' => 'off', 'maxlength' => "255", 'required' => '']
                ),
                'password' => array(
                    'label' => 'Password',
                    'required' => true,
                    'type' => 'password',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '20'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'autocomplete' => 'off', 'maxlength' => "20", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'autocomplete' => 'off', 'maxlength' => "20"]
                ),
                'mobile_no' => array(
                    'label' => 'Mobile Number',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'required' => '']
                ),
                'created_date' => array(
                    'label' => 'Created Date',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'readonly' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'readonly' => '']
                ),
                'country_name' => array(
                    'label' => 'Country Name',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'readonly' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'readonly' => '']
                ),
                'address' => array(
                    'label' => 'Address',
                    'required' => false,
                    'type' => 'textarea',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '1024'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "1024"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "1024"]
                ),
                'postal_code' => array(
                    'label' => 'Postal Code',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15"]
                ),
                'date_of_birth' => array(
                    'label' => 'Date of birth',
                    'required' => false,
                    'type' => 'date',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '1024'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "1024"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "1024"]
                ),
                'gender' => array(
                    'label' => 'Gender',
                    'required' => true,
                    'type' => 'select',
                    'options' => [],
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'required' => '']
                ),

                'is_active' => array(
                    'label' => 'Active Status',
                    'required' => true,
                    'type' => 'select',
                    'options' => ['0' => 'Inactive', '1' => 'Active'],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'required' => '']
                ),
                'kyc_approve_status' => array(
                    'label' => 'KYC Active Status',
                    'required' => true,
                    'type' => 'select',
                    'options' => ['0' => 'Inactive', '1' => 'Active'],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'required' => '']
                ),
                'email_activated' => array(
                    'label' => 'Email Verified',
                    'required' => false,
                    'type' => 'select',
                    'options' => ['0' => 'unVerified', '1' => 'Verified'],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => '']
                ),
            )
        )
    ];

    public $ClientUpdatefields = [
        'user_information' => array(
            'label' => 'User Details',
            'fields' => array(
                'avatar' => [
                    'label' => 'Profile Image',
                    'required' => false,
                    'sub_label' => '1:1 ratio - min 100x100 px',
                    'type' => 'customfile',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['mimes' => 'jpeg,png,jpg,webp', 'max' => '1024'],
                        //                'l_validation' => ['image'=>'','mimes'=>'jpeg,png,jpg,webp','max'=>'1024','
                        //                dimensions'=>'ratio=1/1,min_width=100'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'onchange' => 'readURL(this);', 'accept' => "image/*"],
                    'e_attributes' => ['class' => 'form-control', 'onchange' => 'readURL(this);', 'accept' => "image/*"]
                ],
                'first_name' => array(
                    'label' => 'First Name',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255",'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'disabled' => '']
                ),
                'last_name' => array(
                    'label' => 'Last Name',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255",'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'disabled' => '']
                ),
                'email' => array(
                    'label' => 'User Name',
                    'required' => false,
                    'type' => 'email',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'autocomplete' => 'off', 'maxlength' => "255", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'autocomplete' => 'off', 'maxlength' => "255", 'disabled' => '']
                ),
                'mobile_no' => array(
                    'label' => 'Mobile Number',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => '']
                ),
                'created_date' => array(
                    'label' => 'Created Date',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => '']
                ),
                'country_name' => array(
                    'label' => 'Country Name',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => '']
                ),
                'address' => array(
                    'label' => 'Address',
                    'required' => false,
                    'type' => 'textarea',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '1024'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "1024",'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "1024",'disabled' => '']
                ),
                'postal_code' => array(
                    'label' => 'Postal Code',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'disabled' => '']
                ),
                'date_of_birth' => array(
                    'label' => 'Date of birth',
                    'required' => false,
                    'type' => 'date',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '1024'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "1024", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "1024", 'disabled' => '']
                ),
                'gender' => array(
                    'label' => 'Gender',
                    'required' => false,
                    'type' => 'select',
                    'options' => [],
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => '']
                ),

                'is_active' => array(
                    'label' => 'Active Status',
                    'required' => false,
                    'type' => 'select',
                    'options' => ['0' => 'Inactive', '1' => 'Active'],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => '']
                ),
                'kyc_approve_status' => array(
                    'label' => 'KYC Active Status',
                    'required' => false,
                    'type' => 'select',
                    'options' => ['0' => 'Inactive', '1' => 'Active'],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => '']
                ),
                'email_activated' => array(
                    'label' => 'Email Verified',
                    'required' => false,
                    'type' => 'select',
                    'options' => ['0' => 'unVerified', '1' => 'Verified'],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => ''],
                    'e_attributes' => ['class' => 'form-select select2', 'maxlength' => "255", 'disabled' => '']
                ),
            )
        )
    ];
}
