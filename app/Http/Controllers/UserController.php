<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Listado / Página principal
    public function showUsers()
    {
        // Si usas roles (Spatie), puedes eager load:
        // $users = User::with('roles')->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        return view('pages.users', ['users' => $users]);
    }

    // Crear
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email:rfc,dns|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
            'document'              => 'nullable|string|max:50|' . Rule::unique('users', 'document')->whereNotNull('document'),
            // 'role'               => 'nullable|string' // <- si usas roles
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'document' => $data['document'] ?? null,
        ]);

        // Si usas Spatie Roles:
        // if (!empty($data['role'])) { $user->syncRoles([$data['role']]); }

        return redirect()->back()->with('success', '¡Usuario creado correctamente!');
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('error', '¡El usuario no existe!');
        }

        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => ['required','email:rfc,dns', Rule::unique('users','email')->ignore($user->id)],
            'password'              => 'nullable|string|min:6|confirmed',
            'document'              => [
                'nullable','string','max:50',
                Rule::unique('users','document')->ignore($user->id)->whereNotNull('document')
            ],
            // 'role'               => 'nullable|string'
        ]);

        $user->name     = $data['name'];
        $user->email    = $data['email'];
        $user->document = $data['document'] ?? null;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        // Si usas Spatie Roles:
        // if (!empty($data['role'])) { $user->syncRoles([$data['role']]); }

        return redirect()->back()->with('success', '¡El usuario se ha actualizado correctamente!');
    }

    // Eliminar
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'El usuario no existe.'], 404);
        }

        try {
            $user->delete();
            return response()->json(['success' => 'El usuario se ha eliminado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar el usuario.'], 500);
        }
    }
}
