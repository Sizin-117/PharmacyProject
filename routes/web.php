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
            ->name('Medications.Post.CreateMedications');

        Route::put('update_medications/{id}', [MedicationsController::class, 'updateMedication'])
            ->name('Medications.Update.UpdatedMedications');

        Route::delete('delete_medications/{id}', [MedicationsController::class, 'deleteMedications'])
            ->name('Medications.Delete.DeleteMedications');
    });
