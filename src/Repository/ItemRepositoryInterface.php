<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Item;

interface ItemRepositoryInterface
{
    /**
     * @return Item[]
     */
    public function findAll(): array;
}
