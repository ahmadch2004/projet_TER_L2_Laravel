<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo(Permission::create(['name' => 'edit user']));
        $role->givePermissionTo(Permission::create(['name' => 'delete user']));
		
		$role = Role::create(['name' => 'expert']);
		$role->givePermissionTo(Permission::create(['name' => 'valid objet']));
        
        $role = Role::create(['name' => 'collectionneur']);
		
		Permission::create(['name' => 'create collection']);
        Permission::create(['name' => 'delete collection']);
       
    }
}
