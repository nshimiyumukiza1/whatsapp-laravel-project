<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\WhatsAppService;
use App\Services\OdooService;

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
        // Send product to Odoo
        $odooData = [
            'name' => $product->name,
            'list_price' => $product->price,
            'description' => $product->description,
        ];

        $odooId = $this->odoo->createProduct($odooData);

        // Send WhatsApp notification
        $message = "New Product Created!\n";
        $message .= "Name: {$product->name}\n";
        $message .= "Price: {$product->price}\n";
        $message .= "Description: {$product->description}\n";
        $message .= "Odoo ID: {$odooId}";

        $this->whatsapp->sendMessage('+250794650639', $message);
    }
}