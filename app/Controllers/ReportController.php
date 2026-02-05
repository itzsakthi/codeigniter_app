<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\VehicleModel;
use App\Models\RouteModel;
use App\Models\RoutePickupMergeModel;
use App\Models\PickupPointModel;

class ReportController extends BaseController
{
    public function index()
    {
        return view('reports/index', [
            'vehicles' => (new VehicleModel())->findAll(),
            'routes'   => (new RouteModel())->findAll()
        ]);
    }

    public function filter()
    {
        $vehicleIds = $this->request->getPost('vehicles');
        $routeIds   = $this->request->getPost('routes');
        $driver     = $this->request->getPost('driver');

        $vehicleModel = new VehicleModel();
        $routeModel   = new RouteModel();
        $mergeModel   = new RoutePickupMergeModel();
        $pointModel   = new PickupPointModel();

        $vehicles = $vehicleModel->findAll();
        $routes   = $routeModel->findAll();
        $merges   = $mergeModel->findAll();
        $points   = $pointModel->findAll();

        $routeMap = [];
        foreach ($routes as $r) {
            $routeMap[$r['id']] = $r['route_name'];
        }

        $pickupMap = [];
        foreach ($points as $p) {
            $pickupMap[$p['id']] = $p['point_name'];
        }

        $mergeMap = [];
        foreach ($merges as $m) {
            $mergeMap[$m['route_id']] = $m['pickup_point_ids'];
        }

        $result = [];

        foreach ($vehicles as $v) {

            if ($vehicleIds && !in_array($v['id'], $vehicleIds)) {
                continue;
            }

            if ($driver && stripos($v['driver_name'], $driver) === false) {
                continue;
            }

            $vehicleRouteIds = explode(',', $v['routes']);

            if ($routeIds && !array_intersect($routeIds, $vehicleRouteIds)) {
                continue;
            }

            $routeNames = [];
            $pickupNames = [];

            foreach ($vehicleRouteIds as $rid) {
                if (isset($routeMap[$rid])) {
                    $routeNames[] = $routeMap[$rid];
                }

                if (isset($mergeMap[$rid])) {
                    foreach (explode(',', $mergeMap[$rid]) as $pid) {
                        if (isset($pickupMap[$pid])) {
                            $pickupNames[] = $pickupMap[$pid];
                        }
                    }
                }
            }

            $result[] = [
                'vehicle_name'  => $v['vehicle_name'],
                'routes'        => implode(', ', array_unique($routeNames)),
                'pickup_points' => implode(', ', array_unique($pickupNames)),
                'driver_name'   => $v['driver_name']
            ];
        }

        return $this->response->setJSON($result);
    }
}
