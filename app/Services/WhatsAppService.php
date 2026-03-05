<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $twilio;

    public function __construct()
    {
        // Use env() to read Twilio credentials
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');

        if (!$sid || !$token) {
            Log::error('Twilio credentials not set in .env');
            return;
        }

        $this->twilio = new Client($sid, $token);
    }

    public function sendMessage($to, $message)
    {
        try {
            if (!$this->twilio) {
                Log::error('Twilio client not initialized.');
                return false;
            }

            return $this->twilio->messages->create(
                "whatsapp:$to",
                [
                    'from' => env('TWILIO_WHATSAPP_FROM'),
                    'body' => $message
                ]
            );
        } catch (\Exception $e) {
            Log::error('WhatsApp Send Error: '.$e->getMessage());
            return false; // fail silently
        }
    }
}