<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class AuthController extends BaseController
{
     public function index()
        {
                return view('auth/home');
      }
    
    public function register(){
        return view('auth/register');
    }
    public function store()
{
    $rules = [
        'user_name'        => 'required|min_length[3]|max_length[50]',
        'user_email'       => 'required|valid_email|is_unique[users.user_email]',
        'user_password'    => 'required|min_length[6]|regex_match[^(?=.*[A-Z])(?=.*[@#$%.&?]).+$]',
        'confirm_password' => 'required|matches[user_password]',
        'user_role'        => 'required|in_list[tester,developer,lead]',
    ];

    $messages = [
        'user_email' => [
            'is_unique' => 'User already exists.',
        ],
    ];

    if (!$this->validate($rules, $messages)) {
        // Send back to the registration page, not /login
        return redirect()->to(site_url('register'))->with('form_values', $this->request->getPost(['user_name', 'user_email', 'user_role']))->with('errors', $this->validator->getErrors());
    }

    $user = new UserModel();
    $user->save([
        'user_name'     => $this->request->getPost('user_name'),
        'user_email'    => $this->request->getPost('user_email'),
        'user_password' => password_hash($this->request->getPost('user_password'), PASSWORD_DEFAULT),
        'user_role'     => $this->request->getPost('user_role'),
    ]);

    return redirect()->to('/login')->with('success', 'Registration successful. Please login :).');
}
    public function login(){
        return view('auth/login');
    }
    public function authenticate()
{
    $rules = [
        'user_email' => 'required|valid_email',
        'user_password' => 'required',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back() ->with('form_values', ['user_email' => $this->request->getPost('user_email')])->with('errors', $this->validator->getErrors());
    }

    $userModel = new UserModel();

    $user = $userModel
        ->where('user_email', $this->request->getPost('user_email'))->first();

    if (!$user || !password_verify(
        $this->request->getPost('user_password'),
        $user['user_password']
    )) {
        return redirect()->back()
            ->with('form_values', ['user_email' => $this->request->getPost('user_email')])
            ->with('error', 'Invalid email or password.');
    }

    session()->set([
        'user_id' => $user['user_id'],
        'user_name' => $user['user_name'],
        'user_role' => $user['user_role'],
        'isLoggedIn' => true
    ]);

    switch ($user['user_role']) {

        case 'tester':
            return redirect()->to('/tester/dashboard');

        case 'developer':
            return redirect()->to('/developer/dashboard');

        case 'lead':
            return redirect()->to('/lead/dashboard');

        default:
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Invalid user role.');
    }
}
    public function logout(){
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}
//register, login, logout, authenticate