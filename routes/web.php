<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;

Route::get('/', [DatabaseController::class, 'index'])->name('database.index');
Route::post('/connect', [DatabaseController::class, 'connect'])->name('database.connect');
Route::get('/disconnect', [DatabaseController::class, 'disconnect'])->name('database.disconnect');
Route::get('/tables', [DatabaseController::class, 'tables'])->name('database.tables');
Route::get('/table/{table}', [DatabaseController::class, 'table'])->name('database.table');
Route::get('/sql', [DatabaseController::class, 'sql'])->name('database.sql');
Route::post('/sql', [DatabaseController::class, 'executeSql'])->name('database.executeSql');
Route::post('/sql/clear-history', [DatabaseController::class, 'clearHistory'])->name('database.clearHistory');
Route::post('/table/{table}/create', [DatabaseController::class, 'createRow'])->name('database.createRow');
Route::post('/table/{table}/update', [DatabaseController::class, 'updateRow'])->name('database.updateRow');
Route::post('/table/{table}/delete', [DatabaseController::class, 'deleteRow'])->name('database.deleteRow');
Route::get('/table/{table}/export/csv', [DatabaseController::class, 'exportCSV'])->name('database.exportCSV');
Route::get('/table/{table}/export/sql', [DatabaseController::class, 'exportSQL'])->name('database.exportSQL');
Route::post('/table/{table}/import', [DatabaseController::class, 'importCSV'])->name('database.importCSV');
