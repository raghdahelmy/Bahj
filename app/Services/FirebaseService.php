<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    public static function sendNotification($token, $title, $body)
    {
        $projectId = config('services.fcm.project_id');
        $credentialsPath = base_path(config('services.fcm.credentials')); // ✅ نقرأ من base_path بدلاً من storage_path

        if (!file_exists($credentialsPath)) {
            Log::error("Firebase credentials file not found at: {$credentialsPath}");
            return ['error' => 'Firebase credentials file not found'];
        }

        try {
            $client = new GoogleClient();
            $client->setAuthConfig($credentialsPath);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

            $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];

            $payload = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body'  => $body,
                    ],
                ],
            ];

            $response = Http::withToken($accessToken)
                ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

            return $response->json();

        } catch (\Exception $e) {
            Log::error("🔥 FCM send failed: " . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
}
