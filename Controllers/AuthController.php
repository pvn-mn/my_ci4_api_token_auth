<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController extends Controller
{
    private $key;

    public function __construct()
    {
        $this->key = getenv('JWT_SECRET') ?: "MY_SECRET_KEY";
    }


    public function register()
    {
        return view('auth/register');
    }

 
    public function saveRegister()
    {
        $rules = [
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(", ", $this->validator->getErrors()));
        }

        $userModel = new UserModel();
        $userModel->insert([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to(base_url('auth/login'))->with('success', 'Registration successful, please login.');
    }

    
    public function login()
    {
        return view('auth/login');
    }

    public function verifyLogin()
    {
        $userModel = new UserModel();
        $username  = $this->request->getPost('username');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Invalid username or password.');
        }

        //JWT
        $issuedAt   = time();
        $expire     = $issuedAt + 3600;
        $payload = [
            'iat'  => $issuedAt,
            'exp'  => $expire,
            'data' => [
                'id'       => $user['id'],
                'username' => $user['username'],
                'email'    => $user['email']
            ]
        ];
        $jwt = JWT::encode($payload, $this->key, 'HS256');

        
        session()->set('jwt', $jwt); //for saving token in session

        return redirect()->to(base_url('auth/dashboard'));
    }

  
    public function dashboard()
    {
        $jwt = session()->get('jwt');
        if (!$jwt) {
            return redirect()->to(base_url('auth/login'))->with('error', 'Please login first.');
        }

        try {
           $decoded = JWT::decode($jwt, new Key($this->key, 'HS256'));

            return view('auth/dashboard', [
                'user' => (array)$decoded->data,
                'token' => $jwt,
                'expires_at' => $decoded->exp
            ]);

        } catch (\Exception $e) {
            return redirect()->to(base_url('auth/login'))->with('error', 'Session expired, please login again.');
        }
    }


    public function logout()
    {
        session()->remove('jwt');
        return redirect()->to(base_url('auth/login'))->with('success', 'Logged out successfully.');
    }
}
