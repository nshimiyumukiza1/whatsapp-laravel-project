<?php
use App\Services\OdooService;
use Illuminate\Support\Facades\Route;
use App\Models\Product; // <--- import at the top
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Temporary test route for WhatsApp
Route::get('/create-product', function () {
    Product::create([
        'name' => 'New Laptop',
        'description' => 'High-end gaming laptop',
        'price' => 2500
    ]);

    return 'Product created and WhatsApp message sent!';
});
Route::get('/test-odoo', function() {
    $odoo = new OdooService();
    $result = $odoo->createProduct('Test Laptop', 2500);

    return response()->json($result);
});

Route::get('/test-odoo', function () {
    $odoo = new OdooService();
    return 'OdooService instantiated successfully';
});
