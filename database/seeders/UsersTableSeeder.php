<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userRole = config('roles.models.role')::where('name', '=', 'User')->first();
        $adminRole = config('roles.models.role')::where('name', '=', 'Admin')->first();
        $permissions = config('roles.models.permission')::all();
       $admin_role = DB::table('roles')->where('slug','admin')->first();

        /*
         * Add Users
         *
         */
        if (config('roles.models.defaultUser')::where('email', '=', 'admin@admin.com')->first() === null) {
            $newUser = config('roles.models.defaultUser')::create([
                'first_name'     => 'SuperAdmin',
                'email'    => 'admin@admin.com',
                'password' => bcrypt('password'),
                'role'=>$admin_role->slug,
                'address' => 'No:10,Main road, Batticaloa ,Sri lanka,30234',
                'mobile_no' => '0788907878',
                'email_activated' => 1
            ]);

            $newUser->attachRole($adminRole);
            foreach ($permissions as $permission) {
                $newUser->attachPermission($permission);
            }
        }

        // if (config('roles.models.defaultUser')::where('email', '=', 'user@user.com')->first() === null) {
        //     $newUser = config('roles.models.defaultUser')::create([
        //         'first_name'     => 'User',
        //         'last_name'     => 'user',
        //         'email'    => 'user@user.com',
        //         'password' => bcrypt('password'),
        //         'language_id'=>1,
        //         'address_id' => 1,
        //         'land_no'=>'0657979979',
        //         'mobile_no'=>'0777778799'

        //     ]);

        //     $newUser->attachRole($userRole);
        // }
    }
}
