<?php

namespace App\Controllers;

use App\Models\UserModel;
use Google\Client;
class GoogleAuth extends BaseController

{
    private function googleClient()
    {
        $client = new Client();

        $client->setClientId(env('google.clientId'));
        $client->setClientSecret(env('google.clientSecret'));

        $client->setRedirectUri(
            base_url('auth/google/callback')
        );

        $client->addScope('openid');
        $client->addScope('email');
        $client->addScope('profile');

        return $client;
    }

    // Start Google authentication
    public function login()
    {
        session()->remove('pending_google');

        $client = $this->googleClient();

        $state = bin2hex(random_bytes(32));

        session()->set('google_oauth_state', $state);

        $client->setState($state);

        return redirect()->to($client->createAuthUrl());
    }

    // Google callback
    public function callback()
    {
        $state = $this->request->getGet('state');
        $savedState = session()->get('google_oauth_state');

        session()->remove('google_oauth_state');

        if (
            !is_string($state) ||
            !is_string($savedState) ||
            !hash_equals($savedState, $state)
        ) {
            return redirect()->to('/login')
                ->with('error', 'Invalid Google login request.');
        }

        if ($this->request->getGet('error')) {
            return redirect()->to('/login')
                ->with('error', 'Google login cancelled.');
        }

        $code = $this->request->getGet('code');

        if (!is_string($code) || $code === '') {
            return redirect()->to('/login')
                ->with('error', 'Google login failed.');
        }

        try {
            $client = $this->googleClient();

            $token = $client->fetchAccessTokenWithAuthCode($code);

            if (
                !is_array($token) ||
                isset($token['error']) ||
                empty($token['id_token'])
            ) {
                throw new \RuntimeException('Token exchange failed');
            }

            $payload = $client->verifyIdToken($token['id_token']);

            if (
                !$payload ||
                empty($payload['sub']) ||
                empty($payload['email']) ||
                empty($payload['email_verified'])
            ) {
                throw new \RuntimeException('Invalid Google identity');
            }

            $googleId = (string) $payload['sub'];
            $email = (string) $payload['email'];
            $name = (string) ($payload['name'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Invalid Google email');
            }

            $userModel = new UserModel();

            // Case 1: Google account already linked
            $user = $userModel
                ->where('google_id', $googleId)
                ->first();

            if ($user) {
                return $this->loginUser($user);
            }

            // Save verified Google identity temporarily
            session()->set('pending_google', [
                'google_id' => $googleId,
                'email' => $email,
                'name' => $name,
                'created_at' => time()
            ]);

            // Case 2: Existing BugTrack email
            $existingUser = $userModel
                ->where('user_email', $email)
                ->first();

            if ($existingUser) {
                return redirect()->to('/auth/google/link');
            }

            // Case 3: Completely new user
            return redirect()->to('/auth/google/register');

        } catch (\Throwable $e) {
            log_message(
                'error',
                'Google login error: ' . $e->getMessage()
            );

            return redirect()->to('/login')
                ->with('error', 'Google authentication failed.');
        }
    }

    // Check temporary Google authentication
    private function pendingGoogle()
    {
        $pending = session()->get('pending_google');

        if (
            !is_array($pending) ||
            empty($pending['google_id']) ||
            empty($pending['email']) ||
            empty($pending['created_at']) ||
            time() - $pending['created_at'] > 600
        ) {
            session()->remove('pending_google');
            return null;
        }

        return $pending;
    }

    // Show registration form for new Google users
    public function register()
    {
        $pending = $this->pendingGoogle();

        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Please sign in with Google again.');
        }

        $userModel = new UserModel();

        if ($userModel->where('user_email', $pending['email'])->first()) {
            return redirect()->to('/auth/google/link');
        }

        return view('auth/google_register', [
            'googleName' => $pending['name'] ?? '',
            'googleEmail' => $pending['email']
        ]);
    }

    // Save new Google user
    public function store()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $pending = $this->pendingGoogle();

        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Google session expired. Please try again.');
        }

        $rules = [
            'user_name' => 'required|min_length[3]|max_length[50]',
            'user_role' => 'required|in_list[tester,developer,lead]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        // Avoid duplicate Google accounts
        $linkedUser = $userModel
            ->where('google_id', $pending['google_id'])
            ->first();

        if ($linkedUser) {
            session()->remove('pending_google');
            return $this->loginUser($linkedUser);
        }

        // Existing email must be linked separately
        if ($userModel->where('user_email', $pending['email'])->first()) {
            return redirect()->to('/auth/google/link');
        }

        try {
            $userId = $userModel->insert([
                'user_name' => trim($this->request->getPost('user_name')),
                'user_email' => $pending['email'],
                'user_password' => null,
                'user_role' => $this->request->getPost('user_role'),
                'google_id' => $pending['google_id']
            ]);

            if (!$userId) {
                throw new \RuntimeException('Unable to create account');
            }

            $user = $userModel->find($userId);

            session()->remove('pending_google');

            return $this->loginUser($user);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'Google registration error: ' . $e->getMessage()
            );

            return redirect()->to('/login')
                ->with('error', 'Unable to create Google account.');
        }
    }

    // Show existing-account linking form
    public function link()
    {
        $pending = $this->pendingGoogle();

        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Please sign in with Google again.');
        }

        return view('auth/google_link', [
            'googleEmail' => $pending['email']
        ]);
    }

    // Verify existing password and link Google account
    public function linkAccount()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $pending = $this->pendingGoogle();

        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Google session expired.');
        }

        $password = $this->request->getPost('user_password');

        if (!is_string($password) || $password === '') {
            return redirect()->back()
                ->with('error', 'Please enter your password.');
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('user_email', $pending['email'])
            ->first();

        if (
            !$user ||
            empty($user['user_password']) ||
            !password_verify($password, $user['user_password'])
        ) {
            return redirect()->back()
                ->with('error', 'Invalid password.');
        }

        // Prevent linking an account that already has another Google ID
        if (!empty($user['google_id'])) {
            return redirect()->to('/login')
                ->with('error', 'This account is already linked to Google.');
        }

        // Prevent linking the same Google ID to another user
        $alreadyLinked = $userModel
            ->where('google_id', $pending['google_id'])
            ->first();

        if ($alreadyLinked) {
            return redirect()->to('/login')
                ->with('error', 'Google account is already linked.');
        }

        try {
            $updated = $userModel->update($user['user_id'], [
                'google_id' => $pending['google_id']
            ]);

            if (!$updated) {
                throw new \RuntimeException('Unable to link account');
            }

            session()->remove('pending_google');

            return $this->loginUser($user);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'Google account linking error: ' . $e->getMessage()
            );

            return redirect()->to('/login')
                ->with('error', 'Unable to link Google account.');
        }
    }

    // Create BugTrack login session
    private function loginUser(array $user)
    {
        $dashboards = [
            'tester' => '/tester/dashboard',
            'developer' => '/developer/dashboard',
            'lead' => '/lead/dashboard'
        ];

        $role = $user['user_role'] ?? '';

        if (!isset($dashboards[$role])) {
            return redirect()->to('/login')
                ->with('error', 'Invalid user role.');
        }

        session()->regenerate();

        session()->remove([
            'pending_google',
            'google_oauth_state'
        ]);

        session()->set([
            'user_id' => $user['user_id'],
            'user_name' => $user['user_name'],
            'user_role' => $role,
            'isLoggedIn' => true
        ]);

        return redirect()->to($dashboards[$role]);
    }
}