<?php
namespace App\Models\Backend;

use jeremykenedy\LaravelRoles\Models\Role as ParentRole;

class Role extends ParentRole
{
    protected $table = 'roles';
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
    public $rolePermissions = [
        'Module','Create','Edit','View','Delete','MassDelete','MassApprove'
    ];

    public $modules = [
        'User','Commonsetting','Client','Accountrequest','Account','Accountrequestrejected','Deposit',
        'Depositqueue','Depositaccepted','Depositrejected','Withdraw','Withdrawqueue','Withdrawtaccepted',
        'Withdrawrejected','History','Historydetail','Loginactivitylog','Clientloginactivitylog','Clienthistory',
        'Clienthistorydetail'
    ];
}
