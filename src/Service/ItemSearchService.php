<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\ItemRepositoryInterface;

final class ItemSearchService implements SearchServiceInterface
{
    public function __construct(
        private readonly ItemRepositoryInterface $repository,
    ) {}

    /**
     * @return array<int, array{item: string, category: string, message: string}>
     */
    public function search(string $query): array
    {
        $query = trim($query);

        if (strlen($query) < 2) {
            return [];
        }

        $results = [];

        foreach ($this->repository->findAll() as $item) {
            if (stripos($item->getName(), $query) !== false) {
                $results[] = [
                    'item'     => $item->getName(),
                    'category' => $item->getCategory(),
                    'message'  => $item->getMessage(),
                ];
            }
        }

        return $results;
    }
}
