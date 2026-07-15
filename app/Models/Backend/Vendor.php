<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class Vendor extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $table = 'vendors';
    public $fillable = ['avatar', 'first_name', 'last_name', 'email', 'mobile_number', 'Landline_number', 'language','password', 'remember_token'];
    public $listViewFields = [
        'vendor_information' => [
            'fields' => ['avatar','first_name', 'last_name', 'email', 'language', 'is_active']
        ]
    ];
    public bool $isAddress = true;
    public bool $isShippingAddress = false;
    public bool $isBillingAddress = false;


    public $fields = [
        'vendor_information' => array(
            'label' => 'Vendor Details',
            'fields' => array(
                'avatar' => array(
                    'label' => 'Vendor Image',
                    'required' => true,
                    'sub_label' => '1:1 ratio - min 100x100 px',
                    'type' => 'customfile',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['mimes' => 'jpeg,png,jpg,webp', 'max' => '1024'],
                        //                'l_validation' => ['image'=>'','mimes'=>'jpeg,png,jpg,webp','max'=>'1024','
                        //                dimensions'=>'ratio=1/1,min_width=100'],
                    ],
                    'c_attributes' => ['class' => '', 'onchange' => 'readURL(this);', 'accept' => "image/*"],
                    'e_attributes' => ['class' => '', 'onchange' => 'readURL(this);', 'accept' => "image/*"]
                ),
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
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'email' => array(
                    'label' => 'Email/User Name',
                    'required' => true,
                    'type' => 'email',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => '', 'unique'=>'vendors,email'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'password' => array(
                    'label' => 'Password',
                     'required' => true,
                    'type' => 'password',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '20', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "20", 'required' => 'required'],
                   'e_attributes' => ['class' => 'form-control hide', 'maxlength' => "20"]
               ),
                'Landline_number' => array(
                    'label' => 'Landline Number',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '12'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15"]
                ),
                'mobile_number' => array(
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
                'is_active' => array(
                    'label' => 'Status',
                    'required' => true,
                    'type' => 'select',
                    'options' => ['0' => 'Inactive', '1' => 'Active'],
                    'default' => '0',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'language' => array(
                    'label' => 'Language',
                    'required' => true,
                    'type' => 'select',
                    'options' => ['en' => 'English', 'fr' => 'French', 'du' => 'Dutch'],
                    'default' => 'en',
                    'validation' => [
                        'l_validation' => ['max' => '12', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "15", 'required' => '']
                ),
            )
        ),

 //       'address_information' => array(
  //          'label' => 'Address Details',
   //         'fields' => array(
  //              'address_id' => array(
   //                 'label' => 'Address ',
   //                 'required' => true,
    //                'type' => 'text',
    //                'default' => '',
    //                'validation' => [
    //                    'l_validation' => ['max' => '255', 'required' => ''],
     //               ],
     //               'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
     //               'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
      //          ),
      //      )
      //  )
    ];





}
