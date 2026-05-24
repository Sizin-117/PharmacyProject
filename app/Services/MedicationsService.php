<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use App\Dtos\MedicationDto;
use App\Repositories\MedicationsRepository;

class MedicationsService
{
    protected MedicationsRepository $medicationsRepository;

    public function __construct()
    {
        $this->initializeDependencies();
    }

    public function initializeDependencies()
    {
        $this->medicationsRepository = App::make(MedicationsRepository::class);
    }

    public function getMedication(): array
    {
        return $this->medicationsRepository->getMedication();
    }

    public function createMedication(MedicationDto $dto): void
    {
        $this->medicationsRepository->createMedication($dto);
    }

    public function updateMedication(int $id, MedicationDto $dto): void
    {
        $this->medicationsRepository->updateMedication($id, $dto);
    }

    public function deleteMedication(int $id): void
    {
        $this->medicationsRepository->deleteMedication($id);
    }
}
