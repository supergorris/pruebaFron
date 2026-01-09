<?php

namespace App\Http\Controllers;

use App\Models\Institucion;
use Illuminate\Http\Request;

class InstitucionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $instituciones = Institucion::all();
            return response()->json(['status'=>true, 'instituciones'=>$instituciones],200);
        }catch(\Exception $e){
            return response()->json(['status'=>false, 'message'=>$e->getMessage()],500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request;
        $institucion = new Institucion();
        $institucion->nombre_institucion = $request->nombre_institucion;
        $institucion->direccion = $request->direccion;
        $institucion->telefono = $request->telefono;

        $institucion->save();

        return response()->json([
            "message" => "Registro creado",
            'proyecto' => $institucion
        ]);    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
