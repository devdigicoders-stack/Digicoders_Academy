<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmailApiService
{
    private const ENDPOINT = 'https://thedigicoders.com/Apis/V1/send_html_email';

    /**
     * Send an HTML email via the centralized DigiCoders email API.
     */
    public static function sendHtmlEmail(
        string $to,
        string $subject,
        string $htmlContent,
        string $fromName = 'DigiCoders Academy'
    ): bool {
        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->post(self::ENDPOINT, [
                    'to' => $to,
                    'subject' => $subject,
                    'from_name' => $fromName,
                    'html_content' => $htmlContent,
                ]);

            return $response->successful() && ($response->json('res') === 'success');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
