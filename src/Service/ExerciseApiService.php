<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class ExerciseApiService
{
    private HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

   public function getExercisesByBodyPart(string $bodyPart, int $page = 1): array
{
    try {
        $response = $this->client->request(
            'GET',
            'https://exercisedb-api.vercel.app/api/v1/bodyparts/' . urlencode($bodyPart) . '/exercises',
            [
                'query' => [
                    'page' => $page
                ],
                'headers' => [
                    'Accept' => 'application/json'
                ]
            ]
        );
        $results = $response->toArray(false);
        if (
            !isset($results ['success'])  ||
            $results ['success'] === true 
            
        ) {
            return $results  ;
        }
        

        return [
            'data' => [],
            'metadata' => []
        ];

    } catch (\Throwable $e) {
        return [
            'data' => [],
            'metadata' => []
        ];
    }
}

}
