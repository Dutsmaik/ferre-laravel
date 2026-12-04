<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('rol');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_completo', 'like', "%{$search}%")
                    ->orWhere('correo', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%");
            });
        }

        if ($request->filled('id_rol')) {
            $query->where('id_rol', $request->id_rol);
        }

        if ($request->has('estado') && $request->estado !== '') {
            $query->where('estado', (int) $request->estado);
        }

        $usuarios = $query->orderBy('nombre_completo')->paginate(12)->withQueryString();
        $roles = Rol::orderBy('id_rol')->get();

        return view('admin.usuarios.index', compact('usuarios', 'roles'));
    }

    public function create()
    {
        return redirect()->route('usuarios.index', ['action' => 'create']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_rol' => 'required|exists:roles,id_rol',
            'nombre_completo' => 'required|string|max:150',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ], [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        User::create([
            'id_rol' => $validated['id_rol'],
            'nombre_completo' => trim($validated['nombre_completo']),
            'correo' => trim(strtolower($validated['correo'])),
            'password' => Hash::make($validated['password']),
            'telefono' => trim($validated['telefono'] ?? ''),
            'direccion' => trim($validated['direccion'] ?? ''),
            'estado' => 1,
            'fecha_creacion' => now(),
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario registrado correctamente.');
    }

    public function show(Request $request, $id)
    {
        $usuario = User::with(['rol', 'ventas' => function ($q) {
            $q->orderByDesc('fecha_venta')->take(10);
        }])->findOrFail($id);

        if ($request->wantsJson()) {
            return response()->json($usuario);
        }

        return redirect()->route('usuarios.index', ['action' => 'show', 'id' => $id]);
    }

    public function edit($id)
    {
        return redirect()->route('usuarios.index', ['action' => 'edit', 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'id_rol' => 'required|exists:roles,id_rol',
            'nombre_completo' => 'required|string|max:150',
            'correo' => 'required|email|max:150|unique:usuarios,correo,'.$usuario->id_usuario.',id_usuario',
            'password' => 'nullable|string|min:6',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $data = [
            'id_rol' => $validated['id_rol'],
            'nombre_completo' => trim($validated['nombre_completo']),
            'correo' => trim(strtolower($validated['correo'])),
            'telefono' => trim($validated['telefono'] ?? ''),
            'direccion' => trim($validated['direccion'] ?? ''),
            'estado' => $validated['estado'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggle($id)
    {
        $usuario = User::findOrFail($id);

        // Prevenir desactivarse a uno mismo
        if ($usuario->id_usuario === auth()->user()->id_usuario) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta mientras estás en sesión.');
        }

        $usuario->estado = ! $usuario->estado;
        $usuario->save();

        $estadoStr = $usuario->estado ? 'activado' : 'desactivado';

        return back()->with('success', "Usuario {$estadoStr} exitosamente.");
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id_usuario === auth()->user()->id_usuario) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta mientras estás en sesión.');
        }

        $hasHistory = \Illuminate\Support\Facades\DB::table('ventas')->where('id_usuario', $usuario->id_usuario)->exists()
            || \Illuminate\Support\Facades\DB::table('movimientos_inventario')->where('id_usuario', $usuario->id_usuario)->exists()
            || \Illuminate\Support\Facades\DB::table('mezclas')->where('id_usuario', $usuario->id_usuario)->exists();

        if ($hasHistory) {
            $usuario->estado = 0;
            $usuario->save();

            return back()->with('warning', "El usuario tiene registros asociados (ventas, movimientos o mezclas). Se ha desactivado su cuenta en lugar de eliminarla para preservar la integridad del sistema.");
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
