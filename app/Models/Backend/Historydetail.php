<?php

namespace App\Models\Backend;

class Historydetail extends Base
{

    protected $table = 'history_details';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

    }
    protected $fillable = [
        'history_id',
        'previous_value',
        'current_value',
        'field_type'
    ];

    public $listViewFields = [
        'history_details_information' => [
            'fields' => [
                'history_id',
                'previous_value',
                'current_value',
                'field_type'
                
            ]
        ]
    ];


    public $fields = [
        'history_details_information'=>array(
        'label' =>'history Details',
            'fields' =>array(
                'previous_value' => array(
                    'label' => 'Previous Value',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'current_value' => array(
                    'label' => 'Current Value',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
                'history_id' => array(
                    'label' => '# History Id',
                    'required' => true,
                    'type' => 'reference',
                    'reference_model' => 'History',
                    'reference_function' => 'history',
                    'reference_entityfield' => 'record_id',
                    'link_model' => 'History',
                    'link_table' => 'history',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => '']
                ),
                'field_type' => array(
                    'label' => 'Field Type',
                    'required' => true,
                    'type' => 'text',
                    'default' => '',
                    'validation' => [
                        'l_validation' => ['max' => '255', 'required' => ''],
                    ],
                    'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                    'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                ),
            )
        )
   ];

    public function history()
    {
        return $this->belongsTo('App\Models\Backend\History', 'history_id');
    }


}
