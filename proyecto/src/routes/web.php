<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\studentsController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;



use App\Models\Note;
Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/users', [UserController::class, 'index'])->name('user.index');

//Route::get('/', function () {
//    return view('welcome');
//});
Route::view('/', 'landing.index')->name('home');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');
Route::prefix('users')->group(function () {
    Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');
});

Route::prefix('students')->group(function () {
 // TODO
 Route::get('/by-id', [studentsController::class,'byId'])->name('students.by-id');
 Route::get('/by-lastname', [studentsController::class,'byLastName'])->name('students.by-lastname');
 Route::get('/filter-letter', [studentsController::class,'startsWith'])->name('students.filter-letter');
 Route::get('/filter-lastnames', [studentsController::class,'inLastNames'])->name('students.filter-lastnames');
});

use App\Http\Controllers\RecursoController;

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [
        RecursoController::class, 'createForUser'
        ])->name('recursos.createForUser');

Route::get('/usersWithResources', [
        UserController::class, 'usersWithResources'
        ])->name('users.withResources');

Route::prefix('employees')->group(function () {
 // TODO
 Route::get('/by-id', [EmployeeController::class,'byId'])->name('employees.by-id');
 Route::get('/by-lastname', [EmployeeController::class,'byLastName'])->name('employees.by-lastname');
 Route::get('/filter-letter', [EmployeeController::class,'lastNameStartsWith'])->name('employees.filter-letter');
 Route::get('/filter-year', [EmployeeController::class,'bornIn'])->name('employees.filter-year');
});