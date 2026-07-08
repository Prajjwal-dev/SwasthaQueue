<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmailJsService
{
    public function send(string $templateId, array $templateParams): bool
    {
        $serviceId = config('services.emailjs.service_id');
        $publicKey = config('services.emailjs.public_key');
        $accessToken = config('services.emailjs.access_token');

        if (!$serviceId || !$publicKey || !$templateId) {
            return false;
        }

        $payload = [
            'service_id' => $serviceId,
            'template_id' => $templateId,
            'user_id' => $publicKey,
            'template_params' => $templateParams,
        ];

        if ($accessToken) {
            $payload['accessToken'] = $accessToken;
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://api.emailjs.com/api/v1.0/email/send', $payload);

            if ($response->successful()) {
                return true;
            }

            Log::warning('EmailJS send failed', [
                'service_id' => $serviceId,
                'template_id' => $templateId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $exception) {
            Log::error('EmailJS send exception', [
                'message' => $exception->getMessage(),
                'template_id' => $templateId,
                'service_id' => $serviceId,
            ]);
        }

        return false;
    }
}
