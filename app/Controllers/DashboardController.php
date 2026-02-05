<?php

namespace App\Controllers;
use App\Models\VehicleModel;
use App\Models\RouteModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $vehicleCount = (new VehicleModel())->countAllResults();
        $routeCount   = (new RouteModel())->countAllResults();

        return view('dashboard', [
            'vehicleCount' => $vehicleCount,
            'routeCount'   => $routeCount
        ]);
    }
}
