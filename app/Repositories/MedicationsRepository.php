<?php

namespace App\Repositories;

use App\Dtos\MedicationDto;

class MedicationsRepository
{

    public function getMedication(): array
    {
        $path = public_path('resource/medications.json');
        return json_decode(file_get_contents($path), true) ?? [];
    }

    public function createMedication(MedicationDto $dto): void
    {
        $path = public_path('resource/medications.json');
        $json = file_get_contents($path);
        $medications = json_decode($json, true);

        $newMedication = [
            'id' => count($medications) + 1,
            'name' => $dto->name,
            'laboratory' => $dto->laboratory,
            'stock' => $dto->stock,
            'price' => $dto->price,
            'description' => $dto->description,
        ];

        $medications[] = $newMedication;

        file_put_contents(
            $path,
            json_encode($medications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    public function updateMedication(int $id, MedicationDto $dto): void
    {
        $path = public_path('resource/medications.json');
        $json = file_get_contents($path);
        $medications = json_decode($json, true);

        foreach ($medications as &$medication) {
            if ($medication['id'] === $id) {

                $medication['name'] = $dto->name;
                $medication['description'] = $dto->description;
                $medication['laboratory'] = $dto->laboratory;
                $medication['stock'] = $dto->stock;
                $medication['price'] = $dto->price;

                break;
            }
        }

        file_put_contents(
            $path,
            json_encode($medications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    public function deleteMedication(int $id): void
    {
        $path = public_path('resource/medications.json');
        $json = file_get_contents($path);
        $medications = json_decode($json, true);

        $medications = array_filter($medications, function ($medication) use ($id) {
            return $medication['id'] !== $id;
        });

        $medications = array_values($medications);

        file_put_contents(
            $path,
            json_encode($medications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
