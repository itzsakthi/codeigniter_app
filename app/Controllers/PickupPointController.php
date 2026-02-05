<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PickupPointModel;

class PickupPointController extends BaseController
{
    public function index()
    {
        return view('pickup_points/index', [
            'points' => (new PickupPointModel())->findAll()
        ]);
    } 


    public function create()
    {
        return view('pickup_points/create');
    }


    public function store()
    {
        (new PickupPointModel())->insert([
            'point_name' => $this->request->getPost('point_name')
        ]);
        return redirect()->to('/pickup-points');
    }


    public function edit($id)
    {
        return view('pickup_points/edit', [
            'point' => (new PickupPointModel())->find($id)
        ]);
    }


    public function update($id)
    {
        (new PickupPointModel())->update($id, [
            'point_name' => $this->request->getPost('point_name')
        ]);
        return redirect()->to('/pickup-points');
    }


    public function delete($id)
    {
        (new PickupPointModel())->delete($id);
        return redirect()->to('/pickup-points');
    }
}
