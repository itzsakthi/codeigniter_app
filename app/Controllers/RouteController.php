<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RouteModel;

class RouteController extends BaseController
{
    public function index()
    {
        $model = new RouteModel();
        return view('routes/index', ['routes' => $model->findAll()]);
    }


    public function create()
    {
        return view('routes/create');
    }


    public function store()
    {
        (new RouteModel())->insert([
            'route_name' => $this->request->getPost('route_name')
        ]);
        return redirect()->to('/routes');
    }


    public function edit($id)
    {
        return view('routes/edit', [
            'route' => (new RouteModel())->find($id)
        ]);
    }


    public function update($id)
    {
        (new RouteModel())->update($id, [
            'route_name' => $this->request->getPost('route_name')
        ]);
        return redirect()->to('/routes');
    }


    public function delete($id)
    {
        (new RouteModel())->delete($id);
        return redirect()->to('/routes');
    }
}
