<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;


/*Route::get('/', function () {
    return view('welcome');
});
*/

// Listar todos los alumnos
Route::get('/alumnos', [AlumnoController::class, 'leerAlumnos'])->name('alumnos.index');

// Formulario para crear un nuevo alumno
Route::get('/alumnos/crear', [AlumnoController::class, 'createAlumno'])->name('alumnos.create');

// Guardar nuevo alumno (el formulario anterior manda aquí)
Route::post('/alumnos', [AlumnoController::class, 'guardarNuevoAlumno'])->name('alumnos.store');

// Formulario para editar un alumno existente
Route::get('/alumnos/{id}/editar', [AlumnoController::class, 'editAlumno'])->name('alumnos.edit');

// Actualizar los datos del alumno
Route::put('/alumnos/{id}', [AlumnoController::class, 'updateAlumno'])->name('alumnos.update');

// Eliminar un alumno
Route::delete('/alumnos/{id}', [AlumnoController::class, 'borrarAlumno'])->name('alumnos.destroy');

