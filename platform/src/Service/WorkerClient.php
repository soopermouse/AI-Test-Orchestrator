<?php
namespace App\Service; use Symfony\Contracts\HttpClient\HttpClientInterface;
class WorkerClient { public function __construct(private HttpClientInterface $client){} public function runProject(array $payload): array { $base=$_ENV['WORKER_BASE_URL'] ?? 'http://worker:8001'; $res=$this->client->request('POST',$base.'/api/runs',['json'=>$payload,'timeout'=>600]); return $res->toArray(false); } }
