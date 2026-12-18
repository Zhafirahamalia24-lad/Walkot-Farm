<?php

namespace App\Traits;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

trait ApiTrait
{
    public function get_berita($id)
    {
        $client = new Client();

        try {
            $response = $client->post('https://barat.jakarta.go.id/api/v1/get-berita/' . $id, [
                'headers' => [
                    'Authorization' => env("JAKARTA_BARAT_API_KEY"),
                    'Accept'        => 'application/json',
                ],
            ]);

            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);

            if ($response->getStatusCode() == 200) {
                return $data['data'] ?? null;
            } else {
                return 'Error: ' . $data['message'];
            }
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $response = $e->getResponse();
                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();
                return 'Request failed with status ' . $statusCode . ': ' . $body;
            } else {
                return 'Request failed: ' . $e->getMessage();
            }
        }
    }

    
public function get_latest_berita($tags)
{
    $client = new Client();

    try {
        $url = 'https://barat.jakarta.go.id/api/v1/get-latest-berita-wilayah/'
            . rawurlencode(strtolower($tags));

        $response = $client->post($url, [
            'headers' => [
                'Authorization' => env("JAKARTA_BARAT_API_KEY"),
                'Accept' => 'application/json',
            ],
            'http_errors' => false,
            'timeout' => 15,
        ]);

        $statusCode = $response->getStatusCode();

        $body = $response->getBody()->getContents();

        $data = json_decode($body, true);

        // Periksa status API
        if ($statusCode == 200) {

            $berita = $data['data'] ?? [];

            // Pastikan data berupa array
            if (is_array($berita)) {
                return $berita;
            }

            Log::warning('Format data berita API tidak sesuai.');

            return [];
        }

        // Catat jika API memberikan status selain 200
        Log::warning('API berita gagal memberikan respons.', [
            'status' => $statusCode,
            'message' => $data['message'] ?? 'Unknown error',
        ]);

        return [];

    } catch (\Throwable $e) {

        Log::error('Gagal mengambil berita dari API.', [
            'message' => $e->getMessage(),
        ]);

        return [];
    }
}


    public function get_paginate_berita($tags)
    {
        $client = new Client();
        $queryParams = [];

        $components = parse_url(url()->full());
        if (isset($components['query'])) {
            parse_str($components['query'], $results);

            if (isset($results['page'])) {
                $queryParams['page'] = $results['page'] ?: 1;
            }

            if (isset($results['search']) && !empty($results['search'])) {
                $queryParams['search'] = $results['search'];
                $berita['search'] = $results['search'];
            }
        }

        try {
            $response = $client->post('https://barat.jakarta.go.id/api/v1/get-paginate-berita-wilayah/' . str_replace(' ', '%20', strtolower($tags)), [
                'headers' => [
                    'Authorization' => env("JAKARTA_BARAT_API_KEY"),
                    'Accept'        => 'application/json',
                ],
                'form_params' => [
                    'tags' => strtolower($tags),
                    'page' => $queryParams['page'] ?? 1,
                    'search' => $queryParams['search'] ?? null,
                ],
            ]);

            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);
            if ($data) {
                return $data ?? [];
            }
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $response = $e->getResponse();
                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();
                return 'Request failed with status ' . $statusCode . ': ' . $body;
            } else {
                return 'Request failed: ' . $e->getMessage();
            }
        }
    }
}
