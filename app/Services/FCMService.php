<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FCMService
{
    private $serverKey;
    private $apiUrl = 'https://fcm.googleapis.com/fcm/send';

    public function __construct()
    {
        // Lấy server key từ config hoặc env
        $this->serverKey = config('services.fcm.server_key', env('FCM_SERVER_KEY'));
    }

    /**
     * Gửi notification đến 1 device
     */
    public function sendToToken($token, $title, $body, $data = [])
    {
        if (!$this->serverKey) {
            Log::warning('FCM Server Key not configured');
            return false;
        }

        if (!$token) {
            Log::warning('FCM Token is empty');
            return false;
        }

        try {
            $payload = [
                'to' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'sound' => 'default',
                    'badge' => 1,
                ],
                'data' => $data,
                'priority' => 'high',
            ];

            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, $payload);

            $result = $response->json();
            
            Log::info('FCM Send Result', [
                'token' => substr($token, 0, 20) . '...',
                'success' => $result['success'] ?? false,
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('FCM Send Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Gửi notification đến nhiều devices
     */
    public function sendToTokens($tokens, $title, $body, $data = [])
    {
        if (!$this->serverKey || empty($tokens)) {
            return false;
        }

        try {
            $payload = [
                'registration_ids' => $tokens,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'sound' => 'default',
                ],
                'data' => $data,
                'priority' => 'high',
            ];

            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, $payload);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('FCM Send Multiple Error: ' . $e->getMessage());
            return false;
        }
    }
}
