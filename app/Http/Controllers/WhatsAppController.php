<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;

class WhatsAppController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    public function sendTestMessage()
    {
        $this->whatsapp->sendMessage('+250788123456', 'Hello from Laravel!');
        return 'Message sent!';
    }
}