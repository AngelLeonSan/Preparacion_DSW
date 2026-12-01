<?php

namespace App\Http\Controllers;

use App\Http\Resources\IncidenciaResource;
use App\Models\Incidencia;
use Illuminate\Http\Request;
use App\Http\Requests\StoreIncidenciaRequest;
use App\Http\Requests\UpdateIncidenciaRequest;
use App\Http\Requests\DeleteIncidenciaRequest;



class IncidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Obtenemos todos los datos
        $incidencias = Incidencia::all();
        //Devolvemos convirtiendo en una coleccion 
        return IncidenciaResource::collection($incidencias);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Lo primero es pasarle el Request que nos llega a la clase StoreIncidenciaRequest 
     * para que haga la validacion de los datos
     */
    public function store(StoreIncidenciaRequest $request)
    {
        //Devolvemos el Resource de la incidencia que se ha creado,
        //pasandole los datos validados del Request
        return new IncidenciaResource(
            Incidencia::create(
                //Aqui es donde decimos que solo traiga los datos validaos
                $request->validated()));
    }

    /**
     * Display the specified resource.
     */
    public function show(Incidencia $incidencia)
    {
        //Aqui solo devolvemos el Resource de la incidencia que nos pasan
        return new IncidenciaResource($incidencia);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incidencia $incidencia)
    {
        //
    }

    /**
     * Lo primero es pasarle el Request que nos llega a la clase UpdateIncidenciaRequest 
     * para que haga la validacion de los datos
     */
    public function update(UpdateIncidenciaRequest $request, Incidencia $incidencia)
    {
        //Lo primero que hacemos es actualizar la incidencia,
        //pasandole los datos validados del Request
        $incidencia->update(($request->validated()));
        //Devolvemos el Resource de la incidencia que se ha actualizado
        //pasandole la incidencia que nos llega
        return new IncidenciaResource($incidencia);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteIncidenciaRequest $request, Incidencia $incidencia)
    {
        //Lo primero que hacemos es eliminar la incidencia
        $incidencia->delete();
        ///En este caso lo queharemos sera devolver un mensaje JSON de confirmacion
        return response()->json([
            'message' => 'Incidencia eliminada correctamente'
        ], 200);
    }
}
