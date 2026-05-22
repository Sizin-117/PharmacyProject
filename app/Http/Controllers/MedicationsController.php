<?php

namespace App\Http\Controllers;

use App;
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

    public function createMedication(Request $request): void
    {
        
    }
}
