<?php

namespace App\Models\Backend;

class SystemConfig extends Base
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'system_configs';

    /**
     * The attributes that are not mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name','fieldname','value','type','subtype'];

    /**
     * System Config Layouts Fields Array
     */
    public $layout = [
        'header' => [
            'favicon' => [
                'label' => 'Favicon',
                'required' => false,
                'sub_label'=>'(32px x 32px)',
                'type' => 'customfile',
                'validation' => [
                    'c_validation' => 'type:jpg,png|filesize:1',
                    'l_validation' => 'image|mimes:jpeg,png,jpg|max:2048',
                ],
                'attributes' => ['class'=>'','onchange' =>'readURL(this);','accept'=>"image/*"]
            ],
            'logo' => [
                'label' => 'Company Logo (50x(max)150 px)',
                'required' => true,
                'sub_label'=>'50x(max)150 px',
                'type' => 'customfile',
                'validation' => [
                    'c_validation' => 'type:jpg,png|filesize:1',
                    'l_validation' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                ],
                'attributes' => ['class'=>'','onchange' =>'readURL(this);','accept'=>"image/*"]
            ],
            'logo_alt' => [
                'label' => 'Company Logo alt text',
                'required' => true,
                'type' => 'text',
                'validation' => [
                    'l_validation' => 'required',
                ],
                'attributes' => ['class'=>'form-control','required'=>'required']
            ]
        ],
        'footer' => [
            'copyrights' => [
                'label' => 'Copy Rights',
                'required' => false,
                'type' => 'text',
                'validation' => [
                    'l_validation' => 'required'
                ],
                'attributes' => ['class'=>'form-control']
            ]
        ],
        'home' => [
//            'welcome' => [
//                'label' => 'Welcome Content',
//                'required' => true,
//                'type' => 'textarea',
//                'validation' => [
//
//                ],
//                'attributes' => ['class'=>'form-control ckeditor', 'required'=>'required']
//            ]
        ],
        'social_links' => [
            'facebook' => [
                'label' => 'Facebook Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'twitter' => [
                'label' => 'Twitter Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'googleplus' => [
                'label' => 'Google Plus Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'linkedin' => [
                'label' => 'Linkedin Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'youtube' => [
                'label' => 'Youtube Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'flickr' => [
                'label' => 'Flickr Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'vimeo' => [
                'label' => 'Vimeo Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'digg' => [
                'label' => 'Digg Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ],
            'instagram' => [
                'label' => 'Instagram Link',
                'required' => false,
                'type' => 'text',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control']
            ]
        ],
        'about' => [
            'about_content' => [
                'label' => 'About',
                'required' => true,
                'type' => 'textarea',
                'validation' => [
                ],
                'attributes' => ['class'=>'form-control ckeditor']
            ],
        ]

    ];
}
