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
        ];
        foreach ($permissions as $permission) {
            $ifExist = Permission::where('name',$permission)->first();
            if(!$ifExist){
                Permission::create(['name' => $permission]);
            }            
        }
    }
}
