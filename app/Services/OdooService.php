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
        $this->url = env('ODOO_URL');         // e.g., http://localhost:8069
        $this->db = env('ODOO_DB');           // e.g., odoo_test
        $this->username = env('ODOO_USERNAME'); // e.g., admin
        $this->password = env('ODOO_PASSWORD'); // e.g., admin

        $this->client = new Client([
            'base_uri' => $this->url,
            'timeout'  => 5, // 5 seconds
        ]);
    }

    // Authenticate and get user ID
    protected function authenticate()
    {
        try {
            $response = $this->client->post('/jsonrpc', [
                'json' => [
                    'jsonrpc' => '2.0',
                    'method'  => 'call',
                    'params'  => [
                        'service' => 'common',
                        'method'  => 'login',
                        'args'    => [
                            $this->db,
                            $this->username,
                            $this->password
                        ]
                    ],
                    'id' => time()
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            if (isset($result['result'])) {
                return $result['result']; // user ID
            }

            throw new \Exception('Odoo login failed: '.$response->getBody());

        } catch (\Exception $e) {
            Log::error('Odoo Authentication Error: '.$e->getMessage());
            throw $e;
        }
    }

    // Create product in Odoo
    public function createProduct(array $data)
    {
        try {
            $uid = $this->authenticate();

            $response = $this->client->post('/jsonrpc', [
                'json' => [
                    'jsonrpc' => '2.0',
                    'method'  => 'call',
                    'params'  => [
                        'service' => 'object',
                        'method'  => 'execute_kw',
                        'args'    => [
                            $this->db,
                            $uid,
                            $this->password,
                            'product.product', // Odoo model
                            'create',          // method
                            [$data]            // product data array
                        ]
                    ],
                    'id' => time()
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            return $result['result'] ?? null;

        } catch (\Exception $e) {
            Log::error('Odoo Create Product Error: '.$e->getMessage());
            return null;
        }
    }

    // Optional: test connection
    public function testConnection()
    {
        try {
            $uid = $this->authenticate();
            return "Connected successfully. User ID: $uid";
        } catch (\Exception $e) {
            return "Connection failed: ".$e->getMessage();
        }
    }
}