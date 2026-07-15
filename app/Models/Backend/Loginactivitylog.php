<?php

namespace App\Models\Backend;

class Loginactivitylog extends Base
{

    protected $table = 'login_activity_logs';
    public $moduleLabel = 'Admin Login Activity Logs';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
       // $this->fields['history_information']['fields']['type']['options'] = get_history_types();
    }
    protected $fillable = [
        'ip',
        'browser_details',
        'user_id',
        'login_date_time',
        'logout_date_time'
    ];


    public $listViewFields = [
        'login_activity_information' => [
            'fields' => [
                'ip',
                'browser_details',
                'user_id',
                'login_date_time',
                
            ]
        ]
    ];


    public $fields = [
        'login_activity_information'=>array(
        'label' =>'Login activity Details',
            'fields' =>array(
                'ip' => array(
                    'label' => 'Login IP',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '512', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "512", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "512", 'required' => '']
                ),
                'browser_details' => array(
                    'label' => 'Browser Details',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '1024', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "1024", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "1024", 'required' => '']
                ),
                'login_date_time' => array(
                    'label' => 'Login Date Time',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'logout_date_time' => array(
                    'label' => 'Logout Date Time',
                    'required' => false,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255'],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255"],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255"]
                ),
                'user_id' => array(
                    'label' => 'User',
                    'required' => true,
                    'type' => 'reference',
                    'reference_model' => 'User',
                    'reference_function' => 'users',
                    'reference_entityfield' => 'first_name,last_name',
                    'default' => '',
                    'link_model' => 'User',
                    'link_table' => 'users',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => '']
                ),
            )
        )
   ];

    public function users()
    {
        return $this->belongsTo('App\Models\Backend\User', 'user_id');
    }


}
