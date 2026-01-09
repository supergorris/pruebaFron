<?php

namespace App\Http\Controllers;

use App\Models\SubGrupo;
use Illuminate\Http\Request;

class SubGrupoController extends Controller
{
    public function index()
    {
        try {
            $subgrupos = SubGrupo::all();
            return response()->json(['status'=>true, 'subgrupo'=>$subgrupos],200);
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
        $subgrupo = new SubGrupo();

        $subgrupo->nombre_subgrupo = $request->nombre_analisis;
        $subgrupo->descripcion = $request->descripcion;
        $subgrupo->examen_id = $request->examen_id;
        $subgrupo->save();

        return response()->json([
            "message" => "Registro creado",
            'subgrupo' => $subgrupo
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subgrupo = SubGrupo::findOrFail($id);

        if (!empty($subgrupo)){
            return response()->json($subgrupo);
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
        $subgrupo = SubGrupo::find($id);

        $subgrupo->nombre_subgrupo = $request->nombre_subgrupo;
        $subgrupo->descripcion = $request->descripcion;
        $subgrupo->examen_id = $request->examen_id;
        $subgrupo->save();

        return response()->json([
            "message" => "Registro actualizado",
            'pro$subgrupo' => $subgrupo
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subgrupo = SubGrupo::find($id);
        $subgrupo->delete();

        return response()->json([
            "message" => "Registro eliminado"
        ]);
    }
}
