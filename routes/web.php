<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('dashboard');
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
    Route::resource('doctores', DoctorController::class)
        ->parameters(['doctores' => 'doctor']);

    // PDF doctores
    Route::get('/doctores/pdf', [DoctorController::class, 'reportePDF'])
        ->name('doctores.pdf');


    // 🧑‍🦽 Pacientes
    Route::resource('pacientes', PacienteController::class)
        ->parameters(['pacientes' => 'paciente']);

    // PDF pacientes
    Route::get('/pacientes/pdf', [PacienteController::class, 'pdf'])
        ->name('pacientes.pdf');


    // 📅 Citas médicas
    Route::resource('citas', CitaController::class)
        ->parameters(['citas' => 'cita']);

    // PDF citas (si lo necesitas)
    // Route::get('/citas/pdf', [CitaController::class, 'pdf'])
    //      ->name('citas.pdf');
});

require __DIR__.'/auth.php';
