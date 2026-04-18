<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Services\NodeJwtService;

class LedgerService
{
    protected $token, $jwt;

    public function __construct(NodeJwtService $jwtService)
    {
        $this->jwt = $jwtService;
    }

    protected function client()
    {   
        $this->token = $this->jwt->generate();
        
        return Http::withHeaders([
            'Authorization' => 'Bearer '.$this->token,
        ]);
    }

    public function get($endpoint)
    {
        $url = env('NODE_URL') . $endpoint;
        return $this->client()->get($url)->json();
    }

    public function post($endpoint, $data)
    {
        $url = env('NODE_URL') . $endpoint;
        return $this->client()->post($url, $data)->json();
    }
        
    public function put($endpoint, $data)
    {
        $url = env('NODE_URL') . $endpoint;
        return $this->client()->put($url, $data)->json();
    }

    public function delete($endpoint)
    {
        $url = env('NODE_URL') . $endpoint;
        return $this->client()->delete($url)->json();
    }

    public function getCategories($endpoint)
    {
        $url = env('NODE_URL') . $endpoint;
        return $this->client()->get($url)->json();
    }
}
