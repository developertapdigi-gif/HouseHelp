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
            'admin-job-create',  
            'admin-job-update',
            'admin-job-delete',
            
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

        ];
        foreach ($permissions as $permission) {
            $ifExist = Permission::where('name',$permission)->first();
            if(!$ifExist){
                Permission::create(['name' => $permission]);
            }            
        }
    }
}
