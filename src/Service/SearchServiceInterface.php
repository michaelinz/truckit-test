<?php

declare(strict_types=1);

namespace App\Service;

interface SearchServiceInterface
{
    /**
     * @return array<int, array{item: string, category: string, message: string}>
     */
    public function search(string $query): array;
}
