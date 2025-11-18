<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

require __DIR__.'/auth.php';

Route::get('/test', function () {
    return 'test';
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    // 🧑‍⚕️ Doctores
    // PDF doctores (before resource to avoid conflict)
    Route::get('/doctores/pdf', [DoctorController::class, 'reportePDF'])
        ->name('doctores.pdf');

    Route::resource('doctores', DoctorController::class)
        ->parameters(['doctores' => 'doctor']);


    // 🧑‍🦽 Pacientes
    // PDF pacientes (before resource to avoid conflict)
    Route::get('/pacientes/pdf', [PacienteController::class, 'pdf'])
        ->name('pacientes.pdf');

    Route::resource('pacientes', PacienteController::class)
        ->parameters(['pacientes' => 'paciente']);


    // 📅 Citas médicas
    // PDF citas (before resource to avoid conflict)
    Route::get('/citas/pdf', [CitaController::class, 'pdf'])
          ->name('citas.pdf');

    Route::resource('citas', CitaController::class)
        ->parameters(['citas' => 'cita']);
});
