<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    // POST /api/v1/auth/token
    public function issueToken()
    {
        $data = [
            'access_token' => 'sample_token_123',
            'token_type'   => 'Bearer',
            'expires_in'   => 3600
        ];
        return $this->respond($data, 200);
    }

    // DELETE /api/v1/auth/token
    public function revokeToken()
    {
        $data = [
            'message' => 'Token revoked successfully'
        ];
        return $this->respond($data, 200);
    }
}
