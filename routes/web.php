<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\SimulationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/questionnaire', [QuestionnaireController::class, 'index'])->name('questionnaire');
Route::post('/questionnaire', [QuestionnaireController::class, 'submitForm'])->name('questionnaire.submit');
Route::get('/results', [QuestionnaireController::class, 'showResults'])->name('results');
Route::post('/questionnaire', [QuestionnaireController::class, 'store'])->name('questionnaire.store');

Route::get('/simulation', [SimulationController::class, 'index'])->name('simulation');
Route::post('/simulation/submit', [SimulationController::class, 'submit'])->name('simulation.submit');

require __DIR__.'/auth.php';
