<?php

use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\InstitucionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SubGrupoController;
use App\Models\Institucion;
use GuzzleHttp\Psr7\Message;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::get('/test', function(){
//     return [
//         "name" => "Nelson Fernandez",
//     ];
//     //return '{"name": "Nelson"}';
// });
Route::post('login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('instituciones', [InstitucionController::class, 'index']);

    Route::post('instituciones', [InstitucionController::class, 'store']); 

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('analisis', [AnalisisController::class, 'index']);
    Route::post('analisis', [AnalisisController::class, 'store']);
    Route::get('analisis/{id}', [AnalisisController::class, 'show']);
    Route::post('analisis/{id}', [AnalisisController::class, 'update']);

    Route::get('examenes', [ExamenController::class, 'index']);
    Route::post('examenes', [ExamenController::class, 'store']);
    Route::get('examenes/{id}', [ExamenController::class, 'show']);
    Route::post('examenes/{id}', [ExamenController::class, 'update']);

    Route::get('subgrupo', [SubGrupoController::class, 'index']);
    Route::post('subgrupo', [SubGrupoController::class, 'store']);
    Route::get('subgrupo/{id}', [SubGrupoController::class, 'show']);
    Route::post('subgrupo/{id}', [SubGrupoController::class, 'update']);

    // Route::get('profesionales', [ProfesionalController::class, 'index']);
    // Route::post('profesionales', [ProfesionalController::class, 'store']);
    // Route::get('profesionales/{id}', [ProfesionalController::class, 'show']);
    // Route::post('profesionales/{id}', [ProfesionalController::class, 'update']);

    // Route::get('matriculaciones', [MatriculaActividadController::class, 'index']);
    // Route::post('matriculaciones', [MatriculaActividadController::class, 'store']);
    // Route::get('matriculaciones/{id}', [MatriculaActividadController::class, 'show']);
    // Route::post('matriculaciones/{id}', [MatriculaActividadController::class, 'update']);

    // Route::get('inscripciones', [MatriculaTallerController::class, 'index']);
    // Route::post('inscripciones', [MatriculaTallerController::class, 'store']);
    // Route::get('inscripciones/{id}', [MatriculaTallerController::class, 'show']);
    // Route::post('inscripciones/{id}', [MatriculaTallerController::class, 'update']);

});