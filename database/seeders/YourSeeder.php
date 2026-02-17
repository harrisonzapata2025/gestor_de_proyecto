use App\Models\User;
use Spatie\Permission\Models\Role;

public function run()
{
    $user = User::find(1);
    $adminRole = Role::where('name', 'Administrador')->first();

    // Si usas Spatie:
    $user->assignRole($adminRole->name);

    // Si usas tu propia tabla role_user:
    // $user->roles()->attach($adminRole->id);
}