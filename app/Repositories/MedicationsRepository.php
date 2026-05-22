<?php

namespace App\Repositories;

class MedicationsRepository
{

    public function getMedication(): array
    {
        $path = storage_path('app/resources/medications.json');
        return json_decode(file_get_contents($path),true) ?? [];
    }

    public function createMedication()
    {
        
    }
}
