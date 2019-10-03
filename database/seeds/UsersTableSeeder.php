<?php

use Illuminate\Database\Seeder;
use App\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        // create permissions
        Permission::create(['name' => 'user.list']);
        Permission::create(['name' => 'user.create']);
        Permission::create(['name' => 'user.edit']);
        Permission::create(['name' => 'user.delete']);

        Permission::create(['name' => 'pendaftaran.list']);
        Permission::create(['name' => 'pendaftaran.create']);
        Permission::create(['name' => 'pendaftaran.edit']);
        Permission::create(['name' => 'pendaftaran.delete']);

        Permission::create(['name' => 'igd.list']);
        Permission::create(['name' => 'igd.create']);
        Permission::create(['name' => 'igd.edit']);
        Permission::create(['name' => 'igd.delete']);

        Permission::create(['name' => 'oral.list']);
        Permission::create(['name' => 'oral.create']);
        Permission::create(['name' => 'oral.edit']);
        Permission::create(['name' => 'oral.delete']);

        //ngosongin tabel
        DB::table('users')->delete();

        // Membuat role super
        $superRole = new Role();
        $superRole->name = 'superadmin';
        $superRole->save();

        // Membuat role super
        $adminRole = new Role();
        $adminRole->name = 'admin';
        $adminRole->save();

        // Membuat role admin
        $memberRole = new Role();
        $memberRole->name = 'member';
        $memberRole->save();

        // Membuat sample super admin
        $admin = new User();
        $admin->name = 'Super Admin';
        $admin->username = 'superadmin';
        $admin->email = 'm.choeroni1988@gmail.com';
        $admin->password = bcrypt('rahasia');
        $admin->save();
        $admin->assignRole($superRole);

        // Membuat sample admin
        $admin1 = new User();
        $admin1->name = 'Admin';
        $admin1->username = 'admin';
        $admin1->email = 'aan.faisalal@gmail.com';
        $admin1->password = bcrypt('rahasia');
        $admin1->save();
        $admin1->assignRole($adminRole);

        // Membuat sample member
        $member = new User();
        $member->name = 'Member';
        $member->username = 'member';
        $member->email = 'user@gmail.com';
        $member->password = bcrypt('rahasia');
        $member->save();
        $member->assignRole($memberRole);

        $permission = [
            'user.list',
            'user.create',
            'user.edit',
            'user.delete',
            'pendaftaran.list',
            'pendaftaran.create',
            'pendaftaran.edit',
            'pendaftaran.delete',
            'igd.list',
            'igd.create',
            'igd.edit',
            'igd.delete',
            'oral.list',
            'oral.create',
            'oral.edit',
            'oral.delete',
        ];

        $permissionuser = [
            'pendaftaran.list',
            'pendaftaran.create',
            'pendaftaran.edit',
            'pendaftaran.delete',
            'igd.list',
            'igd.create',
            'igd.edit',
            'igd.delete',
            'oral.list',
            'oral.create',
            'oral.edit',
            'oral.delete',
        ];

        $superRole->givePermissionTo($permission);
        $adminRole->givePermissionTo($permission);
        $memberRole->givePermissionTo($permissionuser);

        $admin->givePermissionTo($permission);
        $admin1->givePermissionTo($permission);
        $member->givePermissionTo($permissionuser);
    }
}
