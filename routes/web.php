<?php
use App\Http\Controllers\MedicationsController;
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('HomeController.Get.Index');

Route::prefix('crud')
    ->group(function () {
        Route::get('medications', [MedicationsController::class, 'index'])
            ->name('Medications.Get.Index');
            
        Route::get('get_medications', [MedicationsController::class, 'getMedication'])
            ->name('Medications.Get.GetMedications');
            
        Route::post('create_medications', [MedicationsController::class, 'createMedication'])
            ->name('Medications.Get.CreateMedications');

        Route::put('update_medications', [MedicationsController::class, 'index'])
            ->name('Medications.Get.UpdateMedications');

        Route::delete('delete_medications', [MedicationsController::class, 'index'])
            ->name('Medications.Get.DeleteMedications');
    });
