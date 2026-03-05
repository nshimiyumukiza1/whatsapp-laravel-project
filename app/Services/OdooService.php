<?php
namespace App\Services;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class OdooService
{
    protected $client;
    protected $url;
    protected $db;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->url = env('ODOO_URL');
        $this->db = env('ODOO_DB');
        $this->username = env('ODOO_USERNAME');
        $this->password = env('ODOO_PASSWORD');

        $this->client = new Client([
            'base_uri' => $this->url,
            'timeout' => 5, // 5 seconds timeout
        ]);
    }

    public function createProduct(array $data)
    {
        try {
            // Example: simple JSON-RPC call to Odoo /api endpoint
            $response = $this->client->post('/api/product.product', [
                'json' => [
                    'jsonrpc' => '2.0',
                    'method' => 'create',
                    'params' => [
                        'db' => $this->db,
                        'username' => $this->username,
                        'password' => $this->password,
                        'data' => $data,
                    ]
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            return $result['result']['id'] ?? null;

        } catch (\Exception $e) {
            Log::error('Odoo Create Product Error: '.$e->getMessage());
            return null; // fail silently
        }
    }
    public function testConnection()
{
    try {
        $response = $this->client->get('/web/database/validate_login', [
            'query' => [
                'db' => $this->db,
                'login' => $this->username,
                'password' => $this->password
            ]
        ]);

        return json_decode($response->getBody(), true);
    } catch (\Exception $e) {
        throw new \Exception('Cannot connect to Odoo: '.$e->getMessage());
    }
}
}