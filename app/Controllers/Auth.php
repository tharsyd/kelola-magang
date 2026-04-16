<?php

namespace App\Controllers;

use App\Libraries\MiniApps;

class Auth extends BaseController
{
    protected $miniApps;

    public function __construct()
    {
        $this->miniApps = new MiniApps();
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Login ke Mini Apps API
        $response = $this->miniApps->login($username, $password);

        if (!$response['status']) {
            return redirect()->back()
                ->with('error', $response['message'] ?? 'Username atau password salah!')
                ->withInput();
        }

        $user  = $response['data']['user'];
        $token = $response['data']['token'];

        // Simpan ke session
        session()->set([
            'logged_in'   => true,
            'token'       => $token,
            'user_id'     => $user['id'],
            'username'    => $user['username'],
            'name'        => $user['name'],
            'role'        => $user['role'],
            'permissions' => $user['permissions'],
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}