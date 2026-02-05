<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RouteModel;
use App\Models\RoutePickupMergeModel;
use App\Models\PickupPointModel;


class RoutePickupMergeController extends BaseController
{
    public function index2()
    {
        $mergeModel = new RoutePickupMergeModel();
        return view('route_pickup_merge/index', [
            'merges' => $mergeModel->findAll()
        ]);
    }

    public function index()
    {
        $mergeModel  = new RoutePickupMergeModel();
        $routeModel  = new RouteModel();
        $pointModel  = new PickupPointModel();

        $routes  = $routeModel->findAll();
        $points  = $pointModel->findAll();
        $merges  = $mergeModel->findAll();

        $routeMap = [];
        foreach ($routes as $r) {
            $routeMap[$r['id']] = $r['route_name'];
        }

        $pickupMap = [];
        foreach ($points as $p) {
            $pickupMap[$p['id']] = $p['point_name'];
        }

        foreach ($merges as &$merge) {
            
            $merge['route_name'] = $routeMap[$merge['route_id']] ?? '';

            $pickupNames = [];
            $pickupIds = explode(',', $merge['pickup_point_ids']);

            foreach ($pickupIds as $pid) {
                if (isset($pickupMap[$pid])) {
                    $pickupNames[] = $pickupMap[$pid];
                }
            }

            $merge['pickup_names'] = implode(', ', $pickupNames);
        }

        return view('route_pickup_merge/index', [
            'merges' => $merges,
            'routes' => $routes,
            'points' => $points
        ]);
    }

    public function create()
    {
        return view('route_pickup_merge/create', [
            'routes' => (new RouteModel())->findAll(),
            'points' => (new PickupPointModel())->findAll()
        ]);
    }


    public function store()
    {
        $pickupIds = $this->request->getPost('pickup_points'); // comes as array


        (new RoutePickupMergeModel())->insert([
            'route_id' => $this->request->getPost('route_id'),
            'pickup_point_ids' => implode(',', $pickupIds)
        ]);


        return redirect()->to('/route-pickup-merge');
    }


    public function edit($id)
    {
        $model = new RoutePickupMergeModel();
        return view('route_pickup_merge/edit', [
            'merge' => $model->find($id),
            'routes' => (new RouteModel())->findAll(),
            'points' => (new PickupPointModel())->findAll()
        ]);
    }


    public function update($id)
    {
        $pickupIds = $this->request->getPost('pickup_points');


        (new RoutePickupMergeModel())->update($id, [
            'route_id' => $this->request->getPost('route_id'),
            'pickup_point_ids' => implode(',', $pickupIds)
        ]);


        return redirect()->to('/route-pickup-merge');
    }


    public function delete($id)
    {
        (new RoutePickupMergeModel())->delete($id);
        return redirect()->to('/route-pickup-merge');
    }
}
