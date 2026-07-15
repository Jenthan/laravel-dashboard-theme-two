<?php

namespace App\Models\Backend;

class History extends Base
{

    protected $table = 'histories';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->fields['history_information']['fields']['type']['options'] = get_history_types();
    }
    protected $fillable = [
        'record_id',
        'model_name',
        'change_on',
        'modified_by',
        'modified_user_name',
        'type'
    ];
    public $listViewFields = [
        'history_information' => [
            'fields' => [
                'record_id',
                'model_name',
                'change_on',
                'modified_by',
                'type'
                
            ]
        ]
    ];


    public $fields = [
        'history_information'=>array(
        'label' =>'history Details',
            'fields' =>array(
                'record_id' => array(
                    'label' => 'Record Id',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'model_name' => array(
                    'label' => 'Model Name',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'change_on' => array(
                    'label' => 'Modified Time',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'modified_by' => array(
                    'label' => 'Modified By',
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
                'type' => array(
                    'label' => 'Type',
                    'required' => true,
                    'type' => 'select',
                    'options' => [],
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control select-search', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control select-search', 'maxlength' => "255", 'required' => '']
                ),
            )
        )
   ];

    public function users()
    {
        return $this->belongsTo('App\Models\Backend\User', 'modified_by');
    }


}
