<?php

namespace App\Http\Controllers;

use App\Enums\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{
    //Aqui crearemos los metodos login y logout 
    public function login(Request $request)
    {
        //Validamos los datos, si no se cumplen envia 422
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        //Recuperamos el usuario, comparando los correos con el buscado
        $usuario = User::where('email', $request->email)->first();
        //Comparamos contraseña hasehada
        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }
        //Dependiendo del rol unas abilities u otras
        if ($usuario->rol === Rol::Socio) {
            //Creo un array con los permisos que tiene permitido usar
            $abilities = ['create', 'update'];
        } elseif ($usuario->rol === Rol::Gestor) {
            $abilities = ['create', 'update', 'delete'];
        } else {
            return response()->json([
                'message' => 'Rol no autorizado'
            ], 403);
        }

        //Guardamos los permisos en un token
        $token = $usuario->createToken('api-token', $abilities);
        //Ahora antes de mandar el response debemos de crear el token en texto plano como pide la actividad
        return response()->json([
            'token' => $token->plainTextToken,
            'rol' => $usuario->rol,
            'message' => 'Has inidicado sesion correctamente'

        ], 200);
    }

    public function logout(Request $request)
    {
        //Obtenemos el usuario autenticado y su token
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Sesion cerrada con exito'
        ], 200);
    }
}
