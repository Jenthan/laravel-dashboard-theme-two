<?php

namespace App\Models\Backend;


use App\Models;

class User extends Models\User
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->fields['user_information']['fields']['role']['options'] = getRolesSelect();
    }
    protected $table = 'users';
    public bool $isBulkDelete = true;
    public bool $isBulkUprow = true;
    public $moduleLabel = 'User Details';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $fillable = ['first_name','last_name','avatar', 'email', 'password', 'role',
        'address','mobile_no','phone_no2','is_active','email_activated'];

    public $listViewFields = [
        'user_information' => [
            'fields' => ['avatar','first_name', 'last_name', 'email', 'role','is_active']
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
                        'l_validation' => ['max' => '255', 'required' => '', 'unique'=>'users,email'],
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
                'role' => array(
                    'label' => 'Role',
                    'required' => true,
                    'type' => 'select',
                    'options' => [],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-select select-search', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-select select-search', 'maxlength' => "255", 'required' => '']
                ),
                'phone_no2' => array(
                    'label' => 'Phone Number',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15"]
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
            )
        )
    ];
}
