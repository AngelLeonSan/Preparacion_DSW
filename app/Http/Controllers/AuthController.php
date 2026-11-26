<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{
    //Aqui crearemos los metodos login y logout 
    public function login(Request $request)
    {
        //Validamos los datos
        $datos = $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        //Recuperamos el usuario, comparando los correos con el buscado
        $usuario = User::where('email', $request->email)->first();
        //Comparamos contraseña
        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        
        
    


    }
}
