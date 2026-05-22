<?php

namespace App\Services;

use App;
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

    public function createMedication()
    {

    }
}
