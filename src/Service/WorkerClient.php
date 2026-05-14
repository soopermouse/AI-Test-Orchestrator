<?php
namespace App\Service;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class WorkerClient
{
    public function __construct(private readonly HttpClientInterface $client, private readonly string $workerBaseUrl) {}
    public function runTest(array $payload): array
    {
        $response = $this->client->request('POST', rtrim($this->workerBaseUrl, '/').'/runs', ['json' => $payload]);
        return $response->toArray(false);
    }
}
