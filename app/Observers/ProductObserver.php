<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class ProductObserver
{
    protected $whatsapp;

    public function __construct()
    {
        $this->whatsapp = new WhatsAppService();
    }

    public function created(Product $product)
    {
        $message = "New Product Created!\n";
        $message .= "Name: {$product->name}\n";
        $message .= "Price: {$product->price}\n";
        $message .= "Description: {$product->description}";

        try {
            $this->whatsapp->sendMessage('+250794650639', $message);
            Log::info('WhatsApp message sent successfully');
        } catch (\Exception $e) {
            Log::error('WhatsApp message failed: '.$e->getMessage());
        }
    }
}