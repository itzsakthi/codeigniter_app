<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\VehicleModel;
use App\Models\RouteModel;

class VehicleController extends BaseController
{
    public function index()
    {
        $vehicleModel = new VehicleModel();
        $routeModel   = new RouteModel();

        $vehicles = $vehicleModel->findAll();
        $routes   = $routeModel->findAll();

        $routeMap = [];
        foreach ($routes as $r) {
            $routeMap[$r['id']] = $r['route_name'];
        }

        foreach ($vehicles as &$v) {
            $names = [];
            foreach (explode(',', $v['routes']) as $rid) {
                if (isset($routeMap[$rid])) {
                    $names[] = $routeMap[$rid];
                }
            }
            $v['route_names'] = implode(', ', $names);
        }

        return view('vehicles/index', [
            'vehicles' => $vehicles,
            'routes'   => $routes
        ]);
    }

    public function store()
    {
        (new VehicleModel())->insert([
            'vehicle_name' => $this->request->getPost('vehicle_name'),
            'routes'    => implode(',', $this->request->getPost('routes')),
            'driver_name'  => $this->request->getPost('driver_name')
        ]);

        return redirect()->to('/vehicles');
    }

    public function update($id)
    {
        (new VehicleModel())->update($id, [
            'vehicle_name' => $this->request->getPost('vehicle_name'),
            'routes'    => implode(',', $this->request->getPost('routes')),
            'driver_name'  => $this->request->getPost('driver_name')
        ]);

        return redirect()->to('/vehicles');
    }

    public function delete($id)
    {
        (new VehicleModel())->delete($id);
        return redirect()->to('/vehicles');
    }
}
