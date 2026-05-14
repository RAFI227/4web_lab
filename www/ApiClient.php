<?php
require_once __DIR__ . '/vendor/autoload.php';
use GuzzleHttp\Client;

class ApiClient {
    private Client $client;
    
    public function __construct() {
        $this->client = new Client(['timeout' => 5.0]);
    }
    
    public function request(string $url): array {
        try {
            $response = $this->client->get($url);
            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
