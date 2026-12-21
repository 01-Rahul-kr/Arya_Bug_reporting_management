<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
     public function index()
        {
                return view('auth/login');
      }
    
    public function register(){
        return view('auth/register');
    }
    public function store(){
        $rules = [
            'user_name' => 'required|min_length[3]|max_length[50]',
            'user_email' => 'required|valid_email|is_unique[users.user_email]',
            'user_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[user_password]',
            'user_role' => 'required|in_list[tester,developer,lead]',
        ];
        if(!this->Validate($rules)){
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $user = new UserModel();
        $user->save([
            'user_name' => $this->request->getPost('user_name'),
            'user_email' => $this->request->getPost('user_email'),
            'user_password' => password_hash($this->request->getPost('user_password'), PASSWORD_DEFAULT),
            'user_role' => $this->request->getPost('user_role'),
        ]);
        return redirect()->to('/login')->with('success', 'Registration successful. Please login :).');
    }
    public function login(){
        return view('auth/login');
    }
    public function authenticate(){
        $rules = [
            'user_email' => 'required|valid_email',
            'user_password' => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $UserModel = new UserModel();
        $user = $UserModel->where('user_email', $this->request->getPost('user_email'))->first();
        if (!$user || !password_verify($this->request->getPost('user_password'), $user['user_password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        $this->session->set('user_id', $user['id']);
        $this->session->set('user_name', $user['name']);
        $this->session->set('user_role', $user['role']);
        return redirect()->to('/dashboard');
    }
    public function logout(){
        $this->session->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}
//register, login, logout, authenticate