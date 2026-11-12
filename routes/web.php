<?php

use App\Http\Controllers\VisiteurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/listerEmployes', [ VisiteurController::class, 'listEmployes']);

Route::get('/ajouterEmploye',[ VisiteurController::class, 'addEmploye']);

Route::get('/connecter', [ VisiteurController::class, 'login']);

Route::post('/authentifier',[ VisiteurController::class, 'auth']);

Route::get('/deconnecter', [ VisiteurController::class, 'logout']);

