<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\SearchServiceInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

final class AutosuggestController
{
    public function __construct(
        private readonly SearchServiceInterface $searchService,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $query = trim((string) $request->query->get('query', ''));

        if (strlen($query) < 2) {
            return $this->json([
                'query'   => $query,
                'results' => [],
                'message' => 'Please enter at least 2 characters.',
            ], 400);
        }

        $results = $this->searchService->search($query);

        $payload = [
            'query'   => $query,
            'results' => $results,
        ];

        if (empty($results)) {
            $payload['message'] = sprintf("No category found for '%s'.", $query);
        }

        return $this->json($payload);
    }

    private function json(array $data, int $status = 200): JsonResponse
    {
        $response = new JsonResponse($data, $status);
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type');

        return $response;
    }
}
