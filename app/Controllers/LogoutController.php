<?php

namespace App\Controllers;

use App\Models\MemberTokenModel;
use CodeIgniter\HTTP\ResponseInterface;

class LogoutController extends BaseController
{
    public function logout()
    {
        // Ambil token dari header Authorization
        $authHeader = $this->request->getHeaderLine('Authorization');

        if (!$authHeader) {
            return $this->response->setJSON([
                'status' => 'fail',
                'message' => 'Token tidak ditemukan pada header Authorization'
            ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // Misal formatnya "Bearer xxxxx"
        $token = str_replace('Bearer ', '', $authHeader);

        $model = new MemberTokenModel();

        // Cek apakah token ada di database
        $dataToken = $model->where('auth_key', $token)->first();

        if (!$dataToken) {
            return $this->response->setJSON([
                'status' => 'fail',
                'message' => 'Token tidak valid atau sudah logout'
            ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // Hapus token dari tabel member_token
        $model->where('auth_key', $token)->delete();

        // Kirim response sukses
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Logout berhasil'
        ])->setStatusCode(ResponseInterface::HTTP_OK);
    }
}
