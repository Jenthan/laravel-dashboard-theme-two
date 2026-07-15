<?php

namespace App\Models\Backend;

class Address extends Base
{

    protected $table = 'addresses';
    protected $fillable = [
        'related_id',
        'related_module',
        'address_type',
        'address_line1',
        'address_line2',
        'city_id',
        'country_id',
        'state_name',
        'postal_code',
        // ... other fields
    ];

    public $listViewFields = ['address_type', 'related_module', 'related_id', 'address_line1', 'address_line2', 'country_name', 'state_name','city_name','postal_code'];

    public $isRedirectBack = true;

    public $fields = [
        'vender_information'=>array(
        'label' =>'Residence Address',
            'fields' =>array(
                        'address_type' => array(
                            'label' => 'Address type',
                            'required' => true,
                            'type' => 'text',
                            'options' => ['Address' => 'Address', 'billing' => 'Ailling Address', 'shipping' => 'Shipping address'],
                            'default' => '',
                            'validation' => [
                                'l_validation' => ['max' => '255', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'form-control select-search', 'maxlength' => "255", 'required' => ''],
                            'e_attributes' => ['class' => 'form-control select-search', 'maxlength' => "255", 'required' => '']
                        ),
                        'address_line1' => array(
                            'label' => 'Address 1',
                            'required' => true,
                            'type' => 'text',
                            'default' => '',
                            'validation' => [
                                'l_validation' => ['max' => '255', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                            'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                        ),
                        'address_line2' => array(
                            'label' => 'Address 2',
                            'required' => true,
                            'type' => 'text',
                            'default' => '',
                            'validation' => [
                                'l_validation' => ['max' => '255', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                            'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                        ),
                        'country_id' => array(
                            'label' => 'Country',
                            'required' => true,
                            'type' => 'reference',
                            'reference_model' => 'Country',
                            'reference_function' => 'country',
                            'reference_entityfield' => 'country_name',
                            'default' => '',
                            'link_model' => 'Country',
                            'link_table' => 'countries',
                            'validation' => [
                                'l_validation' => ['max' => '255', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => ''],
                            'e_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => '']
                        ),
                        'state_name' => array(
                            'label' => 'State Name',
                            'required' => true,
                            'type' => 'text',
                            'default' => '',
                            'link_model' => 'State',
                            'link_table' => 'states',
                            'validation' => [
                                'l_validation' => ['max' => '255', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => ''],
                            'e_attributes' => ['class' => 'form-control', 'maxlength' => "255", 'required' => '']
                        ),
                        'city_id' => array(
                            'label' => 'City',
                            'required' => true,
                            'type' => 'reference',
                            'reference_model' => 'City',
                            'reference_function' => 'city',
                            'reference_entityfield' => 'city_name',
                            'default' => '',
                            'link_model' => 'City',
                            'link_table' => 'cities',
                            'validation' => [
                                'l_validation' => ['max' => '255', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => ''],
                            'e_attributes' => ['class' => 'custom-select js-data-example-ajax', 'maxlength' => "255", 'required' => '']
                        ),
                        'postal_code' => array(
                            'label' => 'Landline Number',
                            'required' => true,
                            'type' => 'text',
                            'default' => '',
                            'validation' => [
                                'l_validation' => ['max' => '25', 'required' => ''],
                            ],
                            'c_attributes' => ['class' => 'form-control', 'maxlength' => "25", 'required' => ''],
                            'e_attributes' => ['class' => 'form-control', 'maxlength' => "25", 'required' => '']
                        ),
            )
        )
   ];

    public function country()
    {
        return $this->belongsTo('App\Models\Backend\Country');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public static function getAddress($id, $moduleName){
        return Address::where('related_id','=', $id)
            ->where('related_module','=',$moduleName)->first();
    }

}
