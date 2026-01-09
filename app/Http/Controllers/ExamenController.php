<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use Illuminate\Http\Request;

class ExamenController extends Controller
{
    public function index()
    {
        try {
            $examenes = Examen::all();
            return response()->json(['status'=>true, 'examen'=>$examenes],200);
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
        $examen = new Examen();

        $examen->examen = $request->examen;
        $examen->descripcion = $request->descripcion;
        $examen->save();

        return response()->json([
            "message" => "Registro creado",
            'examen' => $examen
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $examen = Examen::findOrFail($id);

        if (!empty($examen)){
            return response()->json($examen);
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
        $examen = Examen::find($id);

        $examen->examen = $request->examen;
        $examen->descripcion = $request->descripcion;
        $examen->save();

        return response()->json([
            "message" => "Registro actualizado",
            'pro$examen' => $examen
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $examen = Examen::find($id);
        $examen->delete();

        return response()->json([
            "message" => "Registro eliminado"
        ]);
    }
}
