<?php

use App\Http\Controllers\CalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CalculatorController::class, 'index'])->name('calculator.index');
Route::post('/calculations', [CalculatorController::class, 'store'])->name('calculator.store');
Route::delete('/calculations', [CalculatorController::class, 'destroyAll'])->name('calculator.destroyAll');
Route::delete('/calculations/{calculation}', [CalculatorController::class, 'destroy'])->name('calculator.destroy');
