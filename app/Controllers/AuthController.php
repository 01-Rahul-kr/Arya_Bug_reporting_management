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
            'valid_email'=>'enter valid email address.'
        ],
        'user_password' => [
            'required'    => 'Please enter a password.',
            'min_length'  => 'Password must be at least 6 characters long.',
            'regex_match' => 'Password must be at least 6 characters long and include at least one uppercase letter and one special character (@, #, $, %, ., & or ?).',
        ],
        'confirm_password' => [
            'matches' => 'Confirm password must match the password.',
        ],

        'user_role'=>[
            'required' => 'please pick a role. ',
        ],
        'user_name' =>[
            'required'=>'name field should not be vacant',
            'min_length'=>'minimum length of the character in the name should be 3 ',
        ],

    ];

    if (!$this->validate($rules, $messages)) {
        // Send back to the registration page, not on  /login 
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
    // Clear previous login session
    session()->remove([
        'user_id',
        'user_name',
        'user_role',
        'isLoggedIn'
    ]);

    // Validation rules
    $rules = [
        'user_email' => 'required|valid_email',
        'user_password' => 'required',
    ];

    // Validate form
    if (!$this->validate($rules)) {
        return redirect()->to('/login')
            ->with('form_values', [
                'user_email' => $this->request->getPost('user_email')
            ])
            ->with('errors', $this->validator->getErrors());
    }

    $userModel = new UserModel();

    // Find user by email
    $user = $userModel
        ->where('user_email', $this->request->getPost('user_email'))
        ->first();

    // Verify password
    if (
        !$user ||
        empty($user['user_password']) ||
        !password_verify(
            $this->request->getPost('user_password'),
            $user['user_password']
        )
    ) {
        return redirect()->to('/login')
            ->with('form_values', [
                'user_email' => $this->request->getPost('user_email')
            ])
            ->with('error', 'Invalid email or password.');
    }

    // Dashboard routes
    $dashboards = [
        'tester' => '/tester/dashboard',
        'developer' => '/developer/dashboard',
        'lead' => '/lead/dashboard'
    ];

    // Check valid role
    if (!isset($dashboards[$user['user_role']])) {
        return redirect()->to('/login')
            ->with('error', 'Invalid user role.');
    }

    // Regenerate session after successful authentication
    session()->regenerate();

    // Create login session
    session()->set([
        'user_id' => $user['user_id'],
        'user_name' => $user['user_name'],
        'user_role' => $user['user_role'],
        'isLoggedIn' => true
    ]);

    // Redirect to dashboard
    return redirect()->to($dashboards[$user['user_role']]);
}
    public function logout(){
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}
//register, login, logout, authenticate