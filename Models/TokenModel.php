<?php

namespace App\Models;

use CodeIgniter\Model;

class TokenModel extends Model
{
    protected $table = 'user_tokens';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'token', 'created_at', 'expires_at'];
    public $timestamps = false;
}

