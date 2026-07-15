<?php
return [
    'login' => [
        'title' => 'Login',
        'breadcrumb' => []
    ],
    'backend.config' => [
        'title' => false,
        'breadcrumb' => []
    ],
    'backend.home' => [
        'title' => 'DashBoard',
        'breadcrumb' => [
            'Home' => 'backend.home'
        ]
    ],
    'backend.users' => [
        'title' => 'Users',
        'breadcrumb' => [
            'Home' => 'backend.home',
            'Users' => 'backend.users'
        ]
    ],
    'backend.backend' => [
        'title' => false,
        'breadcrumb' => []
    ],
    'permissionerror' => [
        'title' => '404-Error',
        'breadcrumb' => [

        ]
    ],
    'backend.back' => [
        'title' => false,
        'breadcrumb' => []
    ],
];
