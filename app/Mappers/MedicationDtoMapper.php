<?php

namespace App\Mappers;

use App\Dtos\MedicationDto;
use Illuminate\Http\Request;

class MedicationDtoMapper
{
    public function createFromRequest(Request $request) 
    {
        $dto = new MedicationDto();
        $dto->name = $request->name;
        $dto->laboratory = $request->laboratory;
        $dto->stock = $request->stock;
        $dto->price = $request->price;
        $dto->description = $request->description;
        return $dto;
    }
}
