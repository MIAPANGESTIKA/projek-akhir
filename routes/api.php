<?php

Route::get('/test', function () {
    return response()->json(['status' => 'API OK']);
});



use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\AuthController;


Route::post('/siswa/create', [SiswaController::class, 'create']);
Route::get('/siswa/read', [SiswaController::class, 'read']);
Route::put('/siswa/update', [SiswaController::class, 'update']);
Route::delete('/siswa/delete', [SiswaController::class, 'delete']);

// GURU
Route::post('/guru/create', [GuruController::class, 'create']);
Route::get('/guru/read', [GuruController::class, 'read']);
Route::put('/guru/update', [GuruController::class, 'update']);
Route::delete('/guru/delete', [GuruController::class, 'delete']);

// KELAS
Route::post('/kelas/create', [KelasController::class, 'create']);
Route::get('/kelas/read', [KelasController::class, 'read']);
Route::put('/kelas/update', [KelasController::class, 'update']);
Route::delete('/kelas/delete', [KelasController::class, 'delete']);

// AUTH (TIDAK PERLU TOKEN)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// LOGOUT (WAJIB TOKEN)
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
