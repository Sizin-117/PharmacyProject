<?php

namespace App\Dtos;

class MedicationDto
{
    public ?int $id;
    public string $name;
    public string $laboratory;
    public string $description;
    public int $stock;
    public float $price;
}
