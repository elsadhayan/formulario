<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registrar(Request $request)
    {
        $request->validate([
            'curp' => 'required|string|unique:usuario',
            'contrasena' => 'required|string|min:6',
            'role' => 'required|string',
        ]);

        Usuario::create([
            'curp' => $request->curp,
            'contrasena' => bcrypt($request->contrasena),
            'role' => $request->role
        ]);

        return response()->json(['message' => 'Registro exitoso'], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'curp' => 'required|string',
            'contrasena' => 'required|string'
        ]);

        $usuario = Usuario::where('curp', $request->curp)->first();

        if (!$usuario || !Hash::check($request->contrasena, $usuario->contrasena)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        // ✅ Generar token con Sanctum
        $token = $usuario->createToken('API Token')->plainTextToken;

        // ✅ Respuesta con token incluido
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'message'      => 'Inicio de sesión exitoso',
            'role'         => $usuario->role,
            'id'           => $usuario->id
        ], 200);
    }

public function actualizarPerfil(Request $request, $id)
{
    $request->validate([
        'curp' => 'required|string|max:18|unique:usuario,curp,' . $id,
        'contrasena' => 'nullable|string|min:6'
    ]);

    $usuario = DB::table('usuario')->where('id', $id)->first();

    if (!$usuario) {
        return response()->json(['error' => 'Usuario no encontrado'], 404);
    }

    // Actualización
    $data = ['curp' => $request->curp];

    if (!empty($request->contrasena)) {
        $data['contrasena'] = Hash::make($request->contrasena);
    }

    DB::table('usuario')->where('id', $id)->update($data);

    return response()->json(['mensaje' => 'Perfil actualizado correctamente']);
}

}
