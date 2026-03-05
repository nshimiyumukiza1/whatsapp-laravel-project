<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\WhatsAppService;
use App\Services\OdooService;
use Illuminate\Support\Facades\Log;

class ProductObserver
{
    protected $whatsapp;
    protected $odoo;

    public function __construct()
    {
        $this->whatsapp = new WhatsAppService();
        $this->odoo = new OdooService();
    }

    public function created(Product $product)
    {
        $odooId = null;

        // Send product to Odoo safely
        try {
            $odooData = [
                'name' => $product->name,
                'list_price' => $product->price,
                'description' => $product->description,
            ];

            $odooId = $this->odoo->createProduct($odooData);
        } catch (\Exception $e) {
            Log::error('Odoo Error: '.$e->getMessage());
        }

        // Send WhatsApp safely
        try {
            $message = "New Product Created!\n";
            $message .= "Name: {$product->name}\n";
            $message .= "Price: {$product->price}\n";
            $message .= "Description: {$product->description}\n";
            $message .= "Odoo ID: ".($odooId ?? 'N/A');

            $this->whatsapp->sendMessage('+250794650639', $message);
        } catch (\Exception $e) {
            Log::error('WhatsApp Error: '.$e->getMessage());
        }
    }
}