<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class TokenAuthFilter implements FilterInterface
{
    private $key = "MY_SECRET_KEY"; //must match AuthController

    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return Services::response()->setJSON(['error' => 'Token required'])->setStatusCode(401);
        }

        $jwt = $matches[1];

        try {
            $decoded = JWT::decode($jwt, new Key($this->key, 'HS256'));

            
            $request->user = $decoded->data; //to make the user information optionally available to controllers

        } catch (\Exception $e) {
            return Services::response()
                ->setJSON(['error' => 'Invalid or expired token', 'message' => $e->getMessage()])
                ->setStatusCode(401);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
