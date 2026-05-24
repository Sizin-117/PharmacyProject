<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;
use App\Mappers\MedicationDtoMapper;
use App\Services\MedicationsService;
use Illuminate\Http\Request;

class MedicationsController extends Controller
{
    protected MedicationsService $medicationsService;

    public function __construct()
    {
        $this->initializeDependencies();
    }

    public function initializeDependencies()
    {
        $this->medicationsService = App::make(MedicationsService::class);
    }

    public function index()
    {
        return view('medications.index');
    }

    public function getMedication(): array
    {
        return [
            'medicationList' => $this->medicationsService->getMedication()
        ];
    }

    public function createMedication(Request $request): array
    {
        $dto = (new MedicationDtoMapper())->createFromRequest($request);
        $this->medicationsService->createMedication($dto);

        return [
            'success' => true,
            'message' => 'Medicamento creado correctamente',
        ];
    }

    public function updateMedication(Request $request, int $id): array
    {
        $dto = (new MedicationDtoMapper())->createFromRequest($request);

        $this->medicationsService->updateMedication($id, $dto);

        return [
            'success' => true,
            'message' => 'Medicamento actualizado correctamente',
        ];
    }

    public function deleteMedications(int $id): array
    {
        $this->medicationsService->deleteMedication($id);

        return [
            'success' => true,
            'message' => 'Medicamento fue eliminado correctamente',
        ];
    }
}
