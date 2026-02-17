<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:admin-user 
                            {--email=admin@system.com : Email del administrador}
                            {--password=password123 : Contraseña del administrador}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un usuario administrador con todos los permisos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Verificar si el rol admin existe
        if (!Role::where('name', 'admin')->exists()) {
            $this->error('El rol "admin" no existe. Primero ejecuta el RoleSeeder.');
            return;
        }

        // Crear o actualizar el usuario admin
        $user = User::updateOrCreate(
            ['email' => $this->option('email')],
            [
                'name' => 'Administrador',
                'password' => bcrypt($this->option('password')),
                'email_verified_at' => now()
            ]
        );

        // Asignar rol
        $user->assignRole('admin');

        $this->info('✅ Usuario administrador creado/actualizado correctamente');
        $this->line('🔑 Email: ' . $this->option('email'));
        $this->line('🔒 Password: ' . $this->option('password'));
    }
}