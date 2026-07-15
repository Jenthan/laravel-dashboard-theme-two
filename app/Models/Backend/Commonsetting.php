<?php

namespace App\Models\Backend;


use App\Models;

class Commonsetting extends Models\User
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->fields['setting_information']['fields']['slug']['options'] = getsettingLabel();
    }
    protected $table = 'common_settings';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */

    protected $fillable = ['slug','image','content'];

    public $listViewFields = [
        'setting_information' => [
            'fields' => ['slug','image','content']
        ]
    ];


    public $fields = [
        'setting_information' => array(
            'label' => 'Setting Details',
            'fields' => array(
                'slug' => array(
                    'label' => 'Label',
                    'required' => true,
                    'type' => 'select',
                    'options' => [],
                    'default' => '1',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => '', 'unique'=>'common_settings,slug'],
                    ],
                    'c_attributes' => ['class' => 'form-select select-search', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-select select-search', 'maxlength' => "255", 'required' => '']
                ),
                'image' => [
                    'label' => 'Image',
                    'required' => false,
                    'type' => 'customfile',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['mimes' => 'jpeg,png,jpg,webp,svg', 'max' => '1024'],
                        //                'l_validation' => ['image'=>'','mimes'=>'jpeg,png,jpg,webp','max'=>'1024','
                        //                dimensions'=>'ratio=1/1,min_width=100'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'onchange' => 'readURL(this);', 'accept' => "image/*"],
                    'e_attributes' => ['class' => 'form-control', 'onchange' => 'readURL(this);', 'accept' => "image/*"]
                ],
                'content' => array(
                    'label' => 'Content',
                    'required' => false,
                    'type' => 'textarea',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '1024'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255"]
                ),
            )
        )
    ];
}
