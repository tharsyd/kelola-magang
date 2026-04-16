<?php

namespace App\Libraries;

/**
 * MiniApps Library
 * Menghubungkan Kelola Magang dengan Mini Apps API
 */
class MiniApps
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('MINIAPPS_URL', 'http://localhost:8080');
    }

    /**
     * Login ke Mini Apps dan dapatkan token
     */
    public function login(string $username, string $password): array
    {
        return $this->post('/api/auth/login', [
            'username' => $username,
            'password' => $password,
        ]);
    }

    /**
     * Ambil info user yang sedang login
     */
    public function getMe(string $token): array
    {
        return $this->get('/api/auth/me', $token);
    }

    /**
     * Ambil semua user dari Mini Apps
     */
    public function getUsers(string $token): array
    {
        return $this->get('/api/users', $token);
    }

    /**
     * Cek permission user
     */
    public function checkPermission(string $token, int $userId, string $permission): bool
    {
        $result = $this->get("/api/users/check-permission?user_id={$userId}&permission={$permission}", $token);
        return $result['has_permission'] ?? false;
    }

    /**
     * Kirim log aktivitas ke Mini Apps
     * Dipanggil setiap ada aksi di Kelola Magang
     */
    public function logAudit(
        string $action,
        string $tableName = '',
        int    $recordId  = 0,
        mixed  $oldData   = null,
        mixed  $newData   = null
    ): void {
        $token = session()->get('token');
        if (!$token) return;

        $payload = [
            'action'     => strtoupper($action),
            'table_name' => $tableName,
            'record_id'  => $recordId,
        ];

        if ($oldData) $payload['old_data'] = $oldData;
        if ($newData) $payload['new_data'] = $newData;

        // Kirim ke Mini Apps API (fire and forget - tidak perlu tunggu response)
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $this->baseUrl . '/api/audit/log',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ],
            CURLOPT_TIMEOUT        => 3, // timeout 3 detik agar tidak block
        ]);
        curl_exec($ch);
        curl_close($ch);
    }

    // ===========================
    // HTTP Helper Methods
    // ===========================

    private function get(string $endpoint, string $token = ''): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $this->baseUrl . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ],
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($error) return ['status' => false, 'message' => 'Tidak bisa terhubung ke Mini Apps: ' . $error];
        return json_decode($response, true) ?? ['status' => false, 'message' => 'Response tidak valid'];
    }

    private function post(string $endpoint, array $data, string $token = ''): array
    {
        $headers = ['Content-Type: application/json'];
        if ($token) $headers[] = 'Authorization: Bearer ' . $token;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $this->baseUrl . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => $headers,
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($error) return ['status' => false, 'message' => 'Tidak bisa terhubung ke Mini Apps: ' . $error];
        return json_decode($response, true) ?? ['status' => false, 'message' => 'Response tidak valid'];
    }
}