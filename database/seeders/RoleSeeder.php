<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Ejecuta el seeder de roles y permisos
     */
    public function run()
    {
        $this->resetPermissionCache();
        $this->createPermissions();
        
        $roles = $this->createRolesWithPermissions();
        $this->createUsersWithRoles($roles);
    }

    /**
     * Limpia la caché de permisos
     */
    protected function resetPermissionCache(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Crea los permisos del sistema
     */
    protected function createPermissions(): void
    {
        $permissions = [
            // Dashboard
            'view_dashboard',
            
            // Proyectos
            'view_projects', 'create_projects', 'edit_projects', 
            'delete_projects', 'manage_projects',
            
            // Reportes
            'view_reports', 'generate_reports', 'export_reports',
            
            // Monitor
            'view_tv', 'update_progress',
            
            // Configuración
            'manage_parameters',
            
            // Usuarios
            'manage_users'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }

    /**
     * Crea los roles con sus permisos
     */
    protected function createRolesWithPermissions(): array
    {
        return [
            'admin' => Role::firstOrCreate(['name' => 'admin'])
                ->syncPermissions(Permission::all()),
                
            'gerente' => Role::firstOrCreate(['name' => 'gerente'])
                ->syncPermissions([
                    'view_dashboard',
                    'view_reports',
                    'generate_reports',
                    'view_tv'
                ]),
                
            'especialista' => Role::firstOrCreate(['name' => 'especialista'])
                ->syncPermissions([
                    'view_projects',
                    'create_projects',
                    'edit_projects',
                    'view_reports'
                ])
        ];
    }

    /**
     * Crea usuarios con roles asignados
     */
    protected function createUsersWithRoles(array $roles): void
    {
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@system.com',
                'password' => bcrypt('password123'),
                'role' => $roles['admin']
            ],
            [
                'name' => 'Gerente General',
                'email' => 'gerente@system.com',
                'password' => 'GerentePassword123!',
                'role' => $roles['gerente']
            ],
            [
                'name' => 'Especialista TI',
                'email' => 'especialista@system.com',
                'password' => 'Especialista123!',
                'role' => $roles['especialista']
            ]
        ];

        foreach ($users as $userData) {
            $this->createUser(
                $userData['name'],
                $userData['email'],
                $userData['password'],
                $userData['role']
            );
        }
    }

    /**
     * Crea o actualiza un usuario y le asigna un rol
     */
    protected function createUser(string $name, string $email, string $password, Role $role): User
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now()
            ]
        );

        if (!$user->hasRole($role)) {
            $user->assignRole($role);
        }

        return $user;
    }
}