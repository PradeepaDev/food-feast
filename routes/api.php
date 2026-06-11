<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;


Route::middleware('auth:sanctum')->get('/user', function (\Illuminate\Http\Request $request) {
    return $request->user();
});

//admin
Route::post('/admin/rest/add',[AdminController::class,'store']);