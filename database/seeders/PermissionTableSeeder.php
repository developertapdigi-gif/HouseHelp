<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */


    public function run()
    {
        $permissions = [
            'admin-job-manage',
            'admin-job-list',      
            
            'admin-skill_category-manage',
            'admin-skill_category-list',           
            'admin-skill_category-create',  
            'admin-skill_category-update',
            'admin-skill_category-delete',

            'admin-trader-manage',
            'admin-trader-list',           
            'admin-trader-create',  
            'admin-trader-update',
            'admin-trader-delete',

            'admin-agency-manage',
            'admin-agency-list',           
            'admin-agency-create',  
            'admin-agency-update',
            'admin-agency-delete',

            'admin-sub-user-manage',
            'admin-sub-user-list',

            'admin-trader-manage',
            'admin-trader-list',           
            'admin-trader-create',  
            'admin-trader-update',
            'admin-trader-delete',

            'admin-post-over-wall-manage',
            'admin-post-over-wall-list',  
            'admin-post-over-wall-delete',

            'admin-plan-manage',
            'admin-plan-list',           
            'admin-plan-create',  
            'admin-plan-update',
            'admin-plan-delete',

            'admin-addon-plan-manage',
            'admin-addon-plan-list',           
            'admin-addon-plan-create',  
            'admin-addon-plan-update',
            'admin-addon-plan-delete',

            'admin-subscribers-manage',
            'admin-subscribers-list',

            'admin-badges-manage',
            'admin-badges-list',           
            'admin-badges-create',  
            'admin-badges-update',
            'admin-badges-delete',

            'admin-setting-create',  
            'admin-setting-update',

            'admin-profile-manage',  
            'admin-profile-update',

            'agency-job-manage',
            'agency-job-list',           
            'agency-job-create',  
            'agency-job-update',
            //'agency-job-delete',

            'agency-endrosement-post-manage',
            'agency-endrosement-post-list',  
            'agency-endrosement-post-delete',

            'agency-sub-user-manage',
            'agency-sub-user-list',
            'agency-sub-user-create',  
            'agency-sub-user-update',
            'agency-sub-user-delete',

            'agency-subscription-list',

            'agency-profile-manage',  
            'agency-profile-update',

            'sub-user-profile-manage',  
            'sub-user-profile-update',

        ];
        foreach ($permissions as $permission) {
            $ifExist = Permission::where('name',$permission)->first();
            if(!$ifExist){
                Permission::create(['name' => $permission]);
            }            
        }
    }
}
