<?php
/*-----------http://localhost:8000/experto------------*/
use App\Http\Controllers\ExpertSystemController;
use Illuminate\Support\Facades\Route;

Route::get('/experto', function () {
    return view('expert');
});
Route::post('/evaluar', [ExpertSystemController::class, 'evaluate']);