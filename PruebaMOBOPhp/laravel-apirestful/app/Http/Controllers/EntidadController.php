<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Entidad;
use Illuminate\Support\Facades\Validator;

class EntidadController extends Controller
{
        public function index()
    {
        //Traemos una lista con las entidades
        $entidades = Entidad::all();

        // //Preguntamos si hay entidades en la lista o no
        // if ($entidades->isEmpty()) {
        //     //Retornamos un JSON con el mensaje de que esta vacia la lista
        //     return response()->json([
        //         'message' => 'No hay entidades registradas',
        //         'status' => 200 //Es 200 porque a pesar de que no encuentre registros en la tabla, la peticion fue correcta
        //     ], 404);
        // }

        $data = [
            'entidades' => $entidades,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    //Tenemos que recibir los datos con el request
    public function store(Request $request)
    {
        //Cuando recibamos un dato lo validamos
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string', //escribimos el campo y sus validaciones
            'descripcion' => 'required|string',
            'estado' => 'required',
        ]);

        //En caso de no validarze correctamente mandamos un mensaje de error
        if($validator->fails()) {
            $data =[
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            //Retornamos el error
            return response()->json($data, 400);
        }

        //Creamos la entidad despues de las validaciones
        $entidad = Entidad::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => $request->estado
        ]);
        //Validamos que cuando no se crea la entidad
        if(!$entidad) {
            $data = [
                'message'=> 'Error al crear el estudiante',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        //En caso de poder crearse mandamos el mensaje
        $data = [
            'entidad' => $entidad,
            'status' => 201
        ];

        return response()->json($entidad, 201);
    }

    //En esta funcion le pasamos un ID para buscar una entidad en especifico
    public function show($id)
    {
        $entidad = Entidad::find($id);

        if(!$entidad) {
            $data = [
                'message'=> 'Entidad no encontrada',
                'status' => 404
            ];
            //Devolvemos el error si no encontramos la entidad con el ese ID
            return response()->json($data, 404);
        }

        //Retornamos la entidad si es que existe
        $data = [
            'entidad' => $entidad,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function destroy($id)
    {
        //Colocamos las mismas validaciones que en 'show'
        $entidad = Entidad::find($id);

        if(!$entidad) {
            $data = [
                'message'=> 'Entidad no encontrada',
                'status' => 404
            ];
            //Devolvemos el error si no encontramos la entidad con el ese ID
            return response()->json($data, 404);
        }

        //Eliminamos la entidad
        $entidad->delete();

        //Devolvemos la data eliminada anteriormente
        $data = [
            'entidad' => $entidad,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    //En esta funcion vamos hacer una mezcla de store para recibir los datos que vamos a cambiar
    //Y tambien el id para buscar la entidad que queremos actualizar
    public function update(Request $request, $id)
    {
        $entidad = Entidad::find($id);

                if(!$entidad) {
            $data = [
                'message'=> 'Entidad no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string', //escribimos el campo y sus validaciones
            'descripcion' => 'required|string',
            'estado' => 'required',
        ]);

        if($validator->fails()) {
            $data =[
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            //Retornamos el error
            return response()->json($data, 400);
        }

        //Actualizamos los datos pasando el request a la entidad
        $entidad->nombre = $request->nombre;
        $entidad->descripcion = $request->descripcion;
        $entidad->estado = $request->estado;

        //Guardamos
        $entidad->save();

        //Mandamos mensaje al usuario y devolvemos la entidad con los datos actualizados
        $data = [
            'message' => 'Entidad actualizada con exito!',
            'entidad' => $entidad,
            'status' => 200
        ];

        return response()->json($data, 200);
    }
}
