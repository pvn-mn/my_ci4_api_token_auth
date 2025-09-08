<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    public function index()
    {
        return $this->respond([
            'users' => ['Alice', 'Bob', 'Charlie']
        ]);
    }
}
