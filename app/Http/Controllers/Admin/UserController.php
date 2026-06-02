<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Muestra la lista de todos los usuarios registrados (organizadores).
     */
    public function index()
    {
        // Paginamos de 10 en 10 para no saturar la vista si la plataforma crece
        $users = User::latest()->paginate(10);
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Muestra el detalle de un usuario específico.
     */
    public function show(User $user)
    {
        // Opcional: Cargamos la relación de sus baby showers para verlos en su perfil
        $user->load('babyShowers');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Muestra el formulario para editar a un usuario.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Actualiza los datos del usuario en la base de datos.
     */
    public function update(Request $request, User $user)
    {
        // 1. Validamos los datos. 
        // Notar que en el email excluimos el ID del usuario actual para que no dé error de "email duplicado" si no lo cambia.
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            // Aquí puedes agregar validaciones para roles o permisos si los tienes
        ]);

        // 2. Actualizamos el registro
        $user->update($validated);

        // 3. Redirigimos al panel con mensaje de éxito
        return redirect()->route('admin.users.index')
                        ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Elimina a un usuario de la base de datos.
     */
    public function destroy(User $user)
    {
        // Opcional pero recomendado: Verificar que el administrador no se elimine a sí mismo
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                            ->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                        ->with('success', 'Usuario eliminado de la plataforma.');
    }

    /**
     * MÉTODO PERSONALIZADO: Cambia el estado del usuario (Ej: Suspender / Activar).
     */
    public function changeStatus(User $user)
    {
        // Asumiendo que agregaste una columna booleana llamada 'is_active' en tu migración de users.
        // Este código simplemente invierte el valor actual (si era true, lo pasa a false, y viceversa).
        $user->is_active = !$user->is_active;
        $user->save();

        $estado = $user->is_active ? 'activado' : 'suspendido';

        // Usamos back() para devolver al admin a la pantalla exacta donde estaba
        return back()->with('success', "La cuenta del usuario ha sido $estado.");
    }
}