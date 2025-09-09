<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
      DB::statement('SET FOREIGN_KEY_CHECKS=0;');

      DB::table('permission_role')->truncate();
      DB::table('role_user')->truncate();
      DB::table('permissions')->truncate();
      DB::table('roles')->truncate();

      // 1️⃣ Crear roles
      $adminRole = Role::create(['rol' => 'admin']);
      $tecnicoRole = Role::create(['rol' => 'tecnico']);


      // 2️⃣ Crear permisos
      $createActa = Permission::create(['permission' => 'create_acta']);
      $editActa   = Permission::create(['permission' => 'edit_acta']);
      $deleteActa = Permission::create(['permission' => 'delete_acta']);
      $viewActa   = Permission::create(['permission' => 'view_acta']);

      // 3️⃣ Asignar permisos a roles
      $adminRole->permissions()->attach([$createActa->id, $editActa->id, $deleteActa->id, $viewActa->id]);
      $tecnicoRole->permissions()->attach([$createActa->id, $editActa->id]);

      // 4️⃣ Asignar rol al usuario (id = 1)
      $user = User::find(1);
      if ($user) {
        $user->roles()->attach($adminRole->id);
      }

      $tecnico = User::find(2);
      if($tecnico){
        $tecnico->roles()->attach($tecnicoRole->id);
      }
    }
}
