<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function registerForm()
    {
        return view('register');
    }

    public function register()
    {
        $userModel = new UserModel();
        
        if ($this->request->getMethod() == 'POST') {

            $rules = [
                'name' => 'required',
                'mobile' => 'required|numeric|exact_length[10]',
                'password' => 'required|min_length[6]'
            ];

            if (! $this->validate($rules)) {
                return view('register', [
                    'validation' => $this->validator
                ]);
            }

            $name     = $this->request->getPost('name');
            $mobile   = $this->request->getPost('mobile');
            $password = $this->request->getPost('password');

            // check for duplicate mobile no 
            $exists = $userModel->where('mobile', $mobile)->first();

            if ($exists) {
                return view('register', [
                    'error' => 'Mobile number already exists'
                ]);
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $userModel->insert([
                'name'     => $name,
                'mobile'   => $mobile,
                'password' => $hashedPassword
            ]);

            return redirect()->to('/login');
        }

        return view('register');
    }

    public function loginForm()
    {
        return view('login');
    }

    public function login()
    {
        $userModel = new UserModel();

        if ($this->request->getMethod() === 'POST') {

            $mobile   = $this->request->getPost('mobile');
            $password = $this->request->getPost('password');

            $user = $userModel->where('mobile', $mobile)->first();

            if (! $user) {
                return view('login', ['error' => 'Invalid credentials']);
            }

            // Verift the password
            if (! password_verify($password, $user['password'])) {
                return view('login', ['error' => 'Invalid credentials']);
            }

            session()->set('user_id', $user['id']);
            return redirect()->to('dashboard');
        }

        return view('login');
    }


}
