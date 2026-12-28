<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class FacebookAuth extends BaseController
{
    private const GRAPH_VERSION = 'v22.0';

    public function login()
    {
        if (!env('facebook.clientId') || !env('facebook.clientSecret')) {
            log_message('error', 'Facebook login is not configured.');

            return redirect()->to('/login')
                ->with('error', 'Facebook sign-in is not configured.');
        }

        session()->remove('pending_facebook');
        $state = bin2hex(random_bytes(32));
        session()->set('facebook_oauth_state', $state);

        $authorizationUrl = 'https://www.facebook.com/' . self::GRAPH_VERSION
            . '/dialog/oauth?' . http_build_query([
                'client_id' => env('facebook.clientId'),
                'redirect_uri' => base_url('auth/facebook/callback'),
                'state' => $state,
                'scope' => 'email,public_profile',
                'response_type' => 'code',
            ]);

        return redirect()->to($authorizationUrl);
    }

    public function callback()
    {
        $state = $this->request->getGet('state');
        $savedState = session()->get('facebook_oauth_state');
        session()->remove('facebook_oauth_state');

        if (
            !is_string($state) ||
            !is_string($savedState) ||
            !hash_equals($savedState, $state)
        ) {
            return redirect()->to('/login')
                ->with('error', 'Invalid Facebook login request.');
        }

        if ($this->request->getGet('error')) {
            return redirect()->to('/login')
                ->with('error', 'Facebook login cancelled.');
        }

        $code = $this->request->getGet('code');
        if (!is_string($code) || $code === '') {
            return redirect()->to('/login')
                ->with('error', 'Facebook login failed.');
        }

        try {
            $client = service('curlrequest', [
                'timeout' => 10,
                'http_errors' => false,
            ]);

            $tokenResponse = $client->get(
                'https://graph.facebook.com/' . self::GRAPH_VERSION . '/oauth/access_token',
                ['query' => [
                    'client_id' => env('facebook.clientId'),
                    'client_secret' => env('facebook.clientSecret'),
                    'redirect_uri' => base_url('auth/facebook/callback'),
                    'code' => $code,
                ]]
            );

            $tokenData = $this->responseData($tokenResponse);
            if (empty($tokenData['access_token'])) {
                throw new \RuntimeException('Facebook token exchange failed.');
            }

            $profileResponse = $client->get(
                'https://graph.facebook.com/' . self::GRAPH_VERSION . '/me',
                ['query' => [
                    'fields' => 'id,name,email',
                    'access_token' => $tokenData['access_token'],
                ]]
            );

            $profile = $this->responseData($profileResponse);
            if (
                empty($profile['id']) ||
                empty($profile['email']) ||
                !filter_var($profile['email'], FILTER_VALIDATE_EMAIL)
            ) {
                throw new \RuntimeException('Facebook profile did not provide a valid email.');
            }

            $facebookId = (string) $profile['id'];
            $email = (string) $profile['email'];
            $userModel = new UserModel();

            $user = $userModel->where('facebook_id', $facebookId)->first();
            if ($user) {
                return $this->loginUser($user);
            }

            session()->set('pending_facebook', [
                'facebook_id' => $facebookId,
                'email' => $email,
                'name' => (string) ($profile['name'] ?? ''),
                'created_at' => time(),
            ]);

            if ($userModel->where('user_email', $email)->first()) {
                return redirect()->to('/auth/facebook/link');
            }

            return redirect()->to('/auth/facebook/register');
        } catch (\Throwable $e) {
            log_message('error', 'Facebook login error: ' . $e->getMessage());

            return redirect()->to('/login')
                ->with('error', 'Facebook authentication failed.');
        }
    }

    private function responseData(ResponseInterface $response): array
    {
        if ($response->getStatusCode() !== 200) {
            throw new \RuntimeException('Facebook API request failed.');
        }

        $data = json_decode($response->getBody(), true);
        if (!is_array($data) || isset($data['error'])) {
            throw new \RuntimeException('Facebook API returned an invalid response.');
        }

        return $data;
    }

    private function pendingFacebook(): ?array
    {
        $pending = session()->get('pending_facebook');
        if (
            !is_array($pending) ||
            empty($pending['facebook_id']) ||
            empty($pending['email']) ||
            empty($pending['created_at']) ||
            time() - $pending['created_at'] > 600
        ) {
            session()->remove('pending_facebook');

            return null;
        }

        return $pending;
    }

    public function register()
    {
        $pending = $this->pendingFacebook();
        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Please sign in with Facebook again.');
        }

        if ((new UserModel())->where('user_email', $pending['email'])->first()) {
            return redirect()->to('/auth/facebook/link');
        }

        return view('auth/facebook_register', [
            'facebookName' => $pending['name'],
            'facebookEmail' => $pending['email'],
        ]);
    }

    public function store()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $pending = $this->pendingFacebook();
        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Facebook session expired. Please try again.');
        }

        if (!$this->validate([
            'user_name' => 'required|min_length[3]|max_length[50]',
            'user_role' => 'required|in_list[tester,developer]',
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $linkedUser = $userModel
            ->where('facebook_id', $pending['facebook_id'])
            ->first();
        if ($linkedUser) {
            session()->remove('pending_facebook');

            return $this->loginUser($linkedUser);
        }

        if ($userModel->where('user_email', $pending['email'])->first()) {
            return redirect()->to('/auth/facebook/link');
        }

        try {
            $userId = $userModel->insert([
                'user_name' => trim($this->request->getPost('user_name')),
                'user_email' => $pending['email'],
                'user_password' => null,
                'user_role' => $this->request->getPost('user_role'),
                'facebook_id' => $pending['facebook_id'],
            ]);

            if (!$userId) {
                throw new \RuntimeException('Unable to create account.');
            }

            $user = $userModel->find($userId);
            session()->remove('pending_facebook');

            return $this->loginUser($user);
        } catch (\Throwable $e) {
            log_message('error', 'Facebook registration error: ' . $e->getMessage());

            return redirect()->to('/login')
                ->with('error', 'Unable to create Facebook account.');
        }
    }

    public function link()
    {
        $pending = $this->pendingFacebook();
        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Please sign in with Facebook again.');
        }

        return view('auth/facebook_link', ['facebookEmail' => $pending['email']]);
    }

    public function linkAccount()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $pending = $this->pendingFacebook();
        if (!$pending) {
            return redirect()->to('/login')
                ->with('error', 'Facebook session expired. Please try again.');
        }

        $password = $this->request->getPost('user_password');
        if (!is_string($password) || $password === '') {
            return redirect()->back()->with('error', 'Please enter your password.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('user_email', $pending['email'])->first();
        if (
            !$user ||
            empty($user['user_password']) ||
            !password_verify($password, $user['user_password'])
        ) {
            return redirect()->back()->with('error', 'Invalid password.');
        }

        if (!empty($user['facebook_id'])) {
            return redirect()->to('/login')
                ->with('error', 'This account is already linked to Facebook.');
        }

        if ($userModel->where('facebook_id', $pending['facebook_id'])->first()) {
            return redirect()->to('/login')
                ->with('error', 'Facebook account is already linked.');
        }

        try {
            if (!$userModel->update($user['user_id'], [
                'facebook_id' => $pending['facebook_id'],
            ])) {
                throw new \RuntimeException('Unable to link account.');
            }

            session()->remove('pending_facebook');

            return $this->loginUser($user);
        } catch (\Throwable $e) {
            log_message('error', 'Facebook account linking error: ' . $e->getMessage());

            return redirect()->to('/login')
                ->with('error', 'Unable to link Facebook account.');
        }
    }

    private function loginUser(array $user)
    {
        $dashboards = [
            'tester' => '/tester/dashboard',
            'developer' => '/developer/dashboard',
            'lead' => '/lead/dashboard',
        ];
        $role = $user['user_role'] ?? '';
        if (!isset($dashboards[$role])) {
            return redirect()->to('/login')->with('error', 'Invalid user role.');
        }

        session()->regenerate();
        session()->remove(['pending_facebook', 'facebook_oauth_state']);
        session()->set([
            'user_id' => $user['user_id'],
            'user_name' => $user['user_name'],
            'user_role' => $role,
            'isLoggedIn' => true,
        ]);

        return redirect()->to($dashboards[$role]);
    }
}
