<?php

declare(strict_types=1);

namespace App\Model;

final class Item
{
    public function __construct(
        private readonly string $name,
        private readonly string $category,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getMessage(): string
    {
        return sprintf('%s is a %s', $this->name, strtolower($this->category));
    }
}
