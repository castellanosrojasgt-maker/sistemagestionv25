<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\EntrevistaController;
use App\Http\Controllers\FormatoAdminController;
use App\Http\Controllers\PlantillaAdminController;
use App\Http\Controllers\PreEntrevistaController;

// Ruta de inicio
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// RUTAS PROTEGIDAS (Requieren Login)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return redirect()->route('citas.index');
    })->name('dashboard');

    // Rutas de Citas (CRUD Completo)
    Route::resource('citas', CitaController::class);

    // Rutas de Entrevista (Poligrafista)
    // IMPORTANTE: La ruta más específica (autosave) debe ir ANTES que la general (update)
    
    // Auto-guardado de entrevista (sin afectar guardado final)
    Route::post('/citas/{cita}/entrevista/autosave', [EntrevistaController::class, 'autosave'])
        ->name('entrevistas.autosave');

    Route::get('/citas/{cita}/entrevista', [EntrevistaController::class, 'edit'])
        ->name('entrevistas.editar');

    Route::put('/citas/{cita}/entrevista', [EntrevistaController::class, 'update'])
        ->name('entrevistas.actualizar');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas del Calendario
    Route::get('/calendario', [CitaController::class, 'calendarView'])->name('calendario.index');
    Route::get('/api/citas-eventos', [CitaController::class, 'getEvents'])->name('calendario.events');
    
    // ==========================================
    // Administración de Formatos (No-Code)
    // ==========================================
    Route::get('/admin/formatos', [FormatoAdminController::class, 'index'])->name('admin.formatos.index');
    Route::get('/admin/formatos/create', [FormatoAdminController::class, 'create'])->name('admin.formatos.create');
    Route::post('/admin/formatos', [FormatoAdminController::class, 'store'])->name('admin.formatos.store');
    Route::get('/admin/formatos/{id}/edit', [FormatoAdminController::class, 'edit'])->name('admin.formatos.edit');
    Route::put('/admin/formatos/{id}', [FormatoAdminController::class, 'update'])->name('admin.formatos.update');

    // ==========================================
    // CRUD Preguntas (Plantillas Narrativas)
    // ==========================================
    Route::get('/admin/plantillas', [PlantillaAdminController::class, 'index'])->name('admin.plantillas.index');
    Route::get('/admin/plantillas/create', [PlantillaAdminController::class, 'create'])->name('admin.plantillas.create');
    Route::post('/admin/plantillas', [PlantillaAdminController::class, 'store'])->name('admin.plantillas.store');
    Route::get('/admin/plantillas/{id}/edit', [PlantillaAdminController::class, 'edit'])->name('admin.plantillas.edit');
    Route::put('/admin/plantillas/{id}', [PlantillaAdminController::class, 'update'])->name('admin.plantillas.update');
    Route::post('/admin/plantillas/{id}/toggle', [PlantillaAdminController::class, 'toggleActivo'])->name('admin.plantillas.toggle');
    Route::delete('/admin/plantillas/{id}', [PlantillaAdminController::class, 'destroy'])->name('admin.plantillas.destroy');

}); // <--- FIN del grupo middleware auth

// ==========================================
// RUTAS PÚBLICAS (Pre-Entrevista del Candidato)
// NO requieren login, se accede por token único
// ==========================================
Route::get('/pre-entrevista/{token}', [PreEntrevistaController::class, 'mostrarFormulario'])
    ->name('pre.entrevista.form');

Route::post('/pre-entrevista/{token}', [PreEntrevistaController::class, 'guardarRespuestas'])
    ->name('pre.entrevista.guardar');

require __DIR__.'/auth.php';