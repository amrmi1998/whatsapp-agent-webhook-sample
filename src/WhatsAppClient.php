<?php
declare(strict_types=1);

/** Minimal WhatsApp Cloud API sender. Credentials from environment only. */
final class WhatsAppClient
{
    private string $phoneNumberId;
    private string $token;

    public function __construct()
    {
        $this->phoneNumberId = getenv('WHATSAPP_PHONE_NUMBER_ID') ?: '';
        $this->token = getenv('WHATSAPP_ACCESS_TOKEN') ?: '';
    }

    public function sendText(string $toWaId, string $body): bool
    {
        $url = "https://graph.facebook.com/v21.0/{$this->phoneNumberId}/messages";
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'messaging_product' => 'whatsapp',
                'to' => $toWaId,
                'type' => 'text',
                'text' => ['body' => $body],
            ], JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT => 15,
        ]);
        curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return $status >= 200 && $status < 300;
    }
}
