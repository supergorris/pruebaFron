<?php

namespace App\Http\Controllers;

use App\Models\Analisis;
use Illuminate\Http\Request;

class AnalisisController extends Controller
{
    public function index()
    {
        try {
            $analisis = Analisis::all();
            return response()->json(['status'=>true, 'analisis'=>$analisis],200);
        }catch(\Exception $e){
            return response()->json(['status'=>false, 'message'=>$e->getMessage()],500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $analisis = new Analisis();

        $analisis->nombre_analisis = $request->nombre_analisis;
        $analisis->descripcion = $request->descripcion;
        $analisis->costo = $request->costo;
        $analisis->sub_grupo_id = $request->sub_grupo_id;
        $analisis->save();

        return response()->json([
            "message" => "Registro creado",
            'analisis' => $analisis
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $analisis = Analisis::findOrFail($id);

        if (!empty($analisis)){
            return response()->json($analisis);
        }
        else{
            return response()->json([
                "message" => "El registro no se encuentra"
            ]); 
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $analisis = Analisis::find($id);

        $analisis->nombre_analisis = $request->nombre_analisis;
        $analisis->descripcion = $request->descripcion;
        $analisis->costo = $request->costo;
        $analisis->sub_grupo_id = $request->sub_grupo_id;
        $analisis->save();

        return response()->json([
            "message" => "Registro actualizado",
            'pro$analisis' => $analisis
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $analisis = Analisis::find($id);
        $analisis->delete();

        return response()->json([
            "message" => "Registro eliminado"
        ]);
    }
}
